<x-auth-layout>
    <form method="POST" action="{{ $route }}">
        @csrf
        <h2 class="login-title">Masuk</h2>
        <div class="row">
            <div class="col-12">
                <div class="form-group">
                    <div class="input-group-icon right">
                        <div class="input-icon">
                            <i class="fa fa-envelope"></i>
                        </div>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" placeholder="Username" required autofocus>
                    </div>
                    @error('username') <span class="text-denger small">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <div class="input-group-icon right">
                        <div class="input-icon">
                            <i class="fa fa-lock font-16"></i>
                        </div>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                    </div>
                    @error('password') <span class="text-denger small">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="col-12">
                <div class="form-group d-flex justify-content-between">
                    <label class="ui-checkbox ui-checkbox-info">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span class="input-span"></span>
                        Ingatkan saya
                    </label>
                </div>
            </div>
        </div>
        <div class="form-group">
            <button type="submit" class="btn btn-info btn-block">Masuk</button>
        </div>
    </form>
</x-auth-layout>
