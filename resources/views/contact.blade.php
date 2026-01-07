<!DOCTYPE html>
<html>
<head>
    <title>Contact Form</title>
    <!-- Google reCAPTCHA v2 Script -->
@if(config('recaptcha.enabled'))
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endif


</head>
<body>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('contact.submit') }}">
    @csrf
    <input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
    @error('name') <p style="color:red">{{ $message }}</p> @enderror

    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    @error('email') <p style="color:red">{{ $message }}</p> @enderror

    <!-- reCAPTCHA v2 Checkbox -->
@if(config('recaptcha.enabled'))
<div class="mb-6">
    <div class="g-recaptcha" data-sitekey="{{ config('recaptcha.site_key') }}"></div>
    @error('g-recaptcha-response') <p style="color:red">{{ $message }}</p> @enderror
</div>
@endif

<button type="submit" class="...">
    <i class="fas fa-paper-plane mr-2"></i>Submit
</button>


   
</form>
</form>
<!-- no extra JS required for checkbox v2; script is included in the head when enabled -->

</body>
</html>
