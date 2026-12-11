@extends('layout.default')

@section('title', $__t('Login'))

@section('content')
<div class="eridani-login">
	<div class="eridani-login-card">
		<div class="eridani-login-mark">grocy<span class="eridani-wordmark-dot"></span></div>
		<h2 class="eridani-login-title">@yield('title')</h2>
		<p class="eridani-login-sub">Pantry, fridge &amp; freezer</p>

		<form method="post"
			action="{{ $U('/login') }}"
			id="login-form"
			novalidate>

			<div class="form-group">
				<label for="username">{{ $__t('Username') }}</label>
				<input type="text"
					class="form-control"
					required
					autocomplete="username"
					id="username"
					name="username">
			</div>


			<input type="hidden"
				id="password_base64"
				name="password_base64">
			<div class="form-group">
				<label for="password_input">{{ $__t('Password') }}</label>
				<input type="password"
					class="form-control"
					required
					autocomplete="current-password"
					id="password_input">
				<div id="login-error"
					class="form-text text-danger d-none"></div>
			</div>

			<div class="form-group">
				<div class="custom-control custom-checkbox">
					<input type="checkbox"
						class="form-check-input custom-control-input"
						id="remember_me"
						name="remember_me">
					<label class="form-check-label custom-control-label"
						for="remember_me">
						{{ $__t('Remember Me') }}
					</label>
				</div>
			</div>

			<button id="login-button"
				class="btn btn-success">{{ $__t('Login') }}</button>

		</form>
	</div>
</div>
@stop
