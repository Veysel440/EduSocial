@extends('layouts.app')

@section('content')
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <h2 class="text-center mb-4">{{ __('Hesap Oluşturun') }}</h2>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- İsim Alanı -->
                            <div class="mb-3">
                                <label for="name" class="form-label">{{ __('Ad Soyad') }}</label>
                                <input id="name" type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <!-- E-Posta Alanı -->
                            <div class="mb-3">
                                <label for="email" class="form-label">{{ __('E-Posta Adresi') }}</label>
                                <input id="email" type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <!-- Şifre Alanı -->
                            <div class="mb-3">
                                <label for="password" class="form-label">{{ __('Şifre') }}</label>
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required autocomplete="new-password">
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <!-- Şifre Tekrar Alanı -->
                            <div class="mb-3">
                                <label for="password-confirm" class="form-label">{{ __('Şifreyi Tekrarla') }}</label>
                                <input id="password-confirm" type="password" class="form-control"
                                       name="password_confirmation" required autocomplete="new-password">
                            </div>

                            <!-- Rol Seçimi -->
                            <div class="mb-3">
                                <label for="role" class="form-label">{{ __('Rolünüzü Seçin') }}</label>
                                <select id="role" name="user_type" class="form-select @error('user_type') is-invalid @enderror" required>
                                    <option value="" disabled selected>{{ __('Bir rol seçin') }}</option>
                                    <option value="öğrenci">{{ __('Öğrenci') }}</option>
                                    <option value="mezun">{{ __('Mezun') }}</option>
                                    <option value="veli">{{ __('Veli') }}</option>
                                    <option value="eğitimci">{{ __('Eğitimci') }}</option>
                                </select>
                                @error('user_type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <!-- Kayıt Ol Butonu -->
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    {{ __('Kayıt Ol') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <span>{{ __('Zaten bir hesabınız var mı?') }}</span>
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none">
                                    {{ __('Giriş Yap') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
