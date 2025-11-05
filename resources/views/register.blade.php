<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">

    <title>Document</title>
</head>

<body>
    <h1>Hello Register</h1>

    @if ($success = Session::get('success'))
        <div class="alert alert-success alert-block">
            <!-- <button type="button" class="close" data-dismiss="alert">×</button>	 -->
            <strong>{{ $success }}</strong>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-block">
            <ul>
                @foreach($errors->all() as $error)
                    <div class="alert alert-danger alert-block" role="alert">
                        {{ $error }}
                    </div>
                @endforeach
            </ul>
        </div>
    @endif


    <form action="{{ route('register.account') }}" method="post" class="p-4">
        @csrf

        <div class="form-row">
            <div class="col-md-4 mb-3">
                <label for="first_name">First name</label>
                <input type="text" class="form-control" name="first_name" id="first_name"
                    value="{{ old('first_name') }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label for="middle_name">Middle name</label>
                <input type="text" class="form-control" name="middle_name" id="middle_name"
                    value="{{ old('middle_name') }}">
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="last_name">Last name</label>
                <input type="text" class="form-control" name="last_name" id="last_name" value="{{ old('last_name') }}"
                    required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" required>
                <div class="valid-feedback">
                    Looks good!
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <label for="password">Password</label>
                <input type="password" class="form-control " name="password" id="password" value="{{ old('password') }}"
                    required>
                {{-- <div class="valid-feedback">
                    Looks good!
                </div> --}}
            </div>
            <div class="col-md-4 mb-3">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" class="form-control " name="password_confirmation" id="password_confirmation"
                    required>
                {{-- <div class="valid-feedback">
                    Looks good!
                </div> --}}
            </div>
        </div>


        <button class="btn btn-primary" type="submit">Register</button>
        <span>Already have an account? </span>
        <a href="/login"> Login</a>
    </form>
</body>

</html>