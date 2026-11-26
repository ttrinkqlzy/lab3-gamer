<section>
    <header>
        <h4 class="mb-1 text-danger">Удаление аккаунта</h4>
        <p class="text-muted small mb-4">После удаления аккаунта все его ресурсы и данные будут удалены безвозвратно.</p>
    </header>

    <button type="button" class="btn btn-danger mt-2" onclick="if(confirm('Вы уверены, что хотите удалить аккаунт?')) { document.getElementById('delete-account-form').submit(); }">
        Удалить аккаунт
    </button>

    <form id="delete-account-form" method="post" action="{{ route('profile.destroy') }}" class="d-none">
        @csrf
        @method('delete')

        <div class="mt-3">
            <label for="password" class="form-label fw-bold">Введите пароль для подтверждения</label>
            <input id="password" name="password" type="password" class="form-control" placeholder="Пароль">
            @error('password', 'userDeletion') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>
    </form>
</section>