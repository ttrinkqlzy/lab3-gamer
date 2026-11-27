<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //список всех товаров конкретного пользователя
    public function index($username)
    {
        //ищем пользователя по нику
        $user = \App\Models\User::where('username', $username)->firstOrFail();
        
        $products = $user->products()->withTrashed()->orderBy('id', 'desc')->get();
        
        return view('products.index', compact('products', 'user'));
    }

    //форма создания нового товара
    public function create()
    {
        return view('products.create');
    }

    //сохранение нового товара из формы
    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);

        $validated['user_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $this->saveResizedImage($request->file('image'));
        }

        Product::create($validated);

        //редиректим на страницу текущего пользователя
        return redirect()->route('products.index', auth()->user()->username)
            ->with('success', 'Товар успешно добавлен');
    }

    //детальная страница товара
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    //форма редактирования
    public function edit(Product $product)
    {
        $this->authorize('update-product', $product);
        return view('products.edit', compact('product'));
    }

    //обновление товара
    public function update(Request $request, Product $product)
    {
        $this->authorize('update-product', $product);
        $validated = $this->validateProduct($request, $product);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $this->saveResizedImage($request->file('image'));
        }

        $product->update($validated);

        return redirect()->route('products.index', $product->user->username)
            ->with('success', 'Товар обновлён');
    }

    //мягкое удаление товара
    public function destroy(Product $product)
    {
        $this->authorize('delete-product', $product);
        
        $username = $product->user->username;
        $product->delete();
        
        return redirect()->route('products.index', $username)
            ->with('success', 'Товар удалён');
    }

    //правила валидации
    private function validateProduct(Request $request, ?Product $product = null): array
    {
        //для update игнорируем текущий товар, чтобы не ругалось на своё же название
        $titleUnique = \Illuminate\Validation\Rule::unique('products', 'title')
            ->ignore($product?->id)
            ->whereNull('deleted_at');

        return $request->validate([
            'type'  => 'required|in:Игровая мышь,Механическая клавиатура,Игровой коврик,Игровые наушники, Игровой монитор,Игровое кресло,Веб-камера,Микрофон',
            'title' => ['required', 'string', 'max:255', 'regex:/^[а-яА-ЯёЁa-zA-Z0-9\s\-]+$/u', $titleUnique],
            'short_desc' => 'required|string|max:255',
            'full_desc' => 'required|string',
            'hint_word' => ['required', 'string', 'max:255', 'regex:/^[а-яА-ЯёЁa-zA-Z0-9\s\-]+$/u'],
            'hint_text' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048',
            'released_at'=> 'required|date|before_or_equal:today',
        ], [
            'type.required' => 'Укажите тип товара',
            'type.in' => 'Выберите тип из списка',
            'title.required' => 'Укажите название',
            'title.regex' => 'Название может содержать только буквы, цифры, пробелы и дефис',
            'title.unique' => 'Товар с таким названием уже существует',
            'short_desc.required' => 'Заполните краткое описание',
            'full_desc.required' => 'Заполните полное описание',
            'hint_word.required' => 'Укажите слово-подсказку',
            'hint_word.regex' => 'Слово-подсказка может содержать только буквы, цифры, пробелы и дефис',
            'hint_text.required' => 'Укажите текст подсказки',
            'image.image' => 'Файл должен быть изображением',
            'image.max' => 'Картинка не должна превышать 2 МБ',
            'released_at.required'=> 'Укажите дату релиза',
            'released_at.date' => 'Введите корректную дату',
            'released_at.before_or_equal' => 'Дата релиза не может быть в будущем',
        ]);
    }
    /**
     * сохраняет картинку с изменением размера (600×400, пропорционально)
     * возвращает относительный путь внутри storage/app/public
     */
    private function saveResizedImage($file, string $folder = 'products', int $maxWidth = 600, int $maxHeight = 400): string
    {
        $mime = $file->getMimeType();

        //определяем, чем открывать картинку
        $source = match ($mime) {
            'image/jpeg', 'image/jpg' => imagecreatefromjpeg($file->getRealPath()),
            'image/png' => imagecreatefrompng($file->getRealPath()),
            'image/gif' => imagecreatefromgif($file->getRealPath()),
            'image/webp' => imagecreatefromwebp($file->getRealPath()),
            default => null,
        };

        //если формат не поддерживается сохраняем как есть
        if (!$source) {
            return $file->store($folder, 'public');
        }

        $srcW = imagesx($source);
        $srcH = imagesy($source);

        //вычисляем новые размеры с сохранением пропорций
        $ratio = min($maxWidth / $srcW, $maxHeight / $srcH, 1); //1 не увеличиваем маленькие картинки
        $newW = (int) round($srcW * $ratio);
        $newH = (int) round($srcH * $ratio);

        //создаём пустое изображение нужного размера
        $dest = imagecreatetruecolor($newW, $newH);

        //сохраняем прозрачность для PNG
        if ($mime === 'image/png') {
            imagealphablending($dest, false);
            imagesavealpha($dest, true);
        }

        //копируем и масштабируем
        imagecopyresampled($dest, $source, 0, 0, 0, 0, $newW, $newH, $srcW, $srcH);

        //генерируем имя файла и путь
        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $filename = uniqid('product_', true) . '.' . $extension;
        $relativePath = $folder . '/' . $filename;
        $fullPath = storage_path('app/public/' . $relativePath);

        //создаём папку, если её нет
        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        //сохраняем файл в нужном формате
        match ($mime) {
            'image/jpeg', 'image/jpg' => imagejpeg($dest, $fullPath, 85),
            'image/png'=> imagepng($dest, $fullPath),
            'image/gif'  => imagegif($dest, $fullPath),
            'image/webp' => imagewebp($dest, $fullPath, 85),
        };

        //освобождаем память
        imagedestroy($source);
        imagedestroy($dest);

        return $relativePath;
    }
    //восстановление мягко удаленного товара
    public function restore(Product $product)
    {
        $this->authorize('restore-product', $product);
        
        $product->restore(); // Снимает метку deleted_at
        
        return redirect()->back()->with('success', 'Товар восстановлен');
    }

    //полное удаление из базы безвозвратно
    public function forceDelete(Product $product)
    {
        $this->authorize('force-delete-product', $product);
        
        //если есть картинка удаляем её из хранилища
        if ($product->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
        }
        
        $product->forceDelete(); //удаляет навсегда
        
        return redirect()->back()->with('success', 'Товар удален навсегда');
    }

    public function trashed()
    {
        $this->authorize('restore-product', Product::class);
        $products = Product::onlyTrashed()->with('user')->orderByDesc('deleted_at')->get();
        return view('products.trashed', compact('products'));
    }

    public function restoreAll()
    {
        $this->authorize('restore-product', Product::class);
        Product::onlyTrashed()->restore();
        return back()->with('success', 'Все удалённые товары восстановлены');
    }

    public function forceDeleteAll()
    {
        $this->authorize('force-delete-product', Product::class);
        Product::onlyTrashed()->forceDelete();
        return back()->with('success', 'Все удалённые товары удалены навсегда');
    }
}