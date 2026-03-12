@extends('layouts.login')

@section('content')

    <h1 class="title-login"> Login</h1>


        <form class="mt-4" action="{{ route('login.process')}}" method="POST">
            @csrf
            @method('POST')



        <div class="form_group-login">
            <label for="email" class="form-label-login">E-mail</label>
            <input type="email" name="email" id="email" placeholder="digite seu e-mail" class="form-input-login" value="{{ old('email')}}" required>

        </div>

        <div class="form_group-login">
            <label for="senha" class="form-label-login">Senha</label>
            <input type="senha" name="senha" id="senha" placeholder="digite sua senha" class="form-input-login" value="{{ old('senha')}}" required>

        </div>


        <!-- Link de recuperação de senha -->
        <div class="btn-group-login">
            <a href="#" class="link-login"> Esqueceu a senha?</a>
            <button type="submit" class="btn-primary-md"> Acessar </button>
        </div>

        <div class="mt-4 text-center">
            <a href="#" class="link-login"> Criar nova conta</a>
@endsection