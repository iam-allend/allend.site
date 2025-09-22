@include('backend.components.header') 
@include('backend.components.alert')

    <div class="container-fluid h-100">
        <div class="container d-flex justify-content-center align-items-center h-100">
            <div class="card p-2" style="max-width: 550px;">
                <div class="card-header text-center border-0 pt-5">
                    <h3 class="mb-0">Welcome Back Admin</h3>
                    <p>LogIn to continue!</p>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('auth.login.process') }}">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group form-group-default">
                                <label>Email</label>
                                <input name="email" type="text" class="form-control" placeholder="example@gmail.com"/>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group form-group-default mb-1">
                                <label>Password</label>
                                <input name="password" type="password" class="form-control" placeholder="******"/>
                            </div>
                            <p class="ms-2 text-muted small">Lupa password?<a href=""> klik disini</a></p>
                        </div>
                        <div class="col-12">
                            <div class="form-group form-group-default mb-0 border-1">
                                <label>OTP</label>
                                <input name="otp" type="text" class="form-control mb-2" placeholder="123XXX"/>
                                <a href="" class="small">Kirim Code</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-0 py-4 d-flex justify-content-center gap-2 text-center">
                        <button type="submit" class="btn btn-info w-100">LogIn</button>
                        <a href="/" class="btn btn-black w-100">Back</a>
                    </div>
                </form>
            </div>

        </div>
    </div>

@include('backend.components.endbody') 
