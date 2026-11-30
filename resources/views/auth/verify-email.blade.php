
@extends('templates.layouts.shop')

@section('title', 'Verificação de e-mail')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-5 text-center">

                    <h2 class="mb-4" style="color: #7041a6;">
                        Fairy Teacher
                    </h2>

                    <h4>Verifique seu e-mail</h4>

                    <p class="text-muted mt-3">
                        Obrigado por se cadastrar!
                        Antes de continuar, confirme seu endereço
                        de e-mail pelo link de verificação enviado.
                    </p>

                    @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success">
                            Um novo link de verificação foi enviado.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf

                        <button type="submit"
                            class="btn btn-primary mt-3"
                            style="background-color: #7041a6; border: none;">
                            Reenviar e-mail
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
