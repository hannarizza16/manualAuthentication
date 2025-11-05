<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
    integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
  <title>Login</title>
</head>

<body>
  <h1>Login</h1>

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
          <div class="alert alert-danger" role="alert">
            {{ $error }}
          </div>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('login.account') }}" method="post" class="p-4">
    @csrf
    <div class="form-group">
      <label for="email">Email address</label>
      <input type="email" class="form-control" name="email" value="{{ old('email') }}" id="email"
        aria-describedby="emailHelp">
      <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
    </div>
    <div class="form-group">
      <label for="password">Password</label>
      <input type="password" class="form-control" name="password" id="password">
    </div>
    {{-- <div class="form-group form-check">
      <input type="checkbox" class="form-check-input" id="exampleCheck1">
      <label class="form-check-label" for="exampleCheck1">Check me out</label>
    </div> --}}
    <button type="submit" class="btn btn-primary">Login</button>
    <a href="/register"> Sign Up</a>
  </form>
</body>

</html>