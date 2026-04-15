@extends('templates.main_template')

@section('content')

    <main class="container">
        <h1>API DRIVE PARTS</h1>

        @foreach ($movimentacoes as $movimentacao)
            <div class="d-flex alert alert-danger">
                <p><strong>Mov_id:</strong> {{ $movimentacao->mov_id }}</p>
                <p class="mx-2"><strong>Mov_Tipo:</strong> {{ $movimentacao->mov_tipo }}</p>
                <p><strong>Mov_qtd:</strong> {{ $movimentacao->mov_qtd }}</p>
                <p class="mx-2"><strong>Pro_id</strong>: {{ $movimentacao->pro_id }}</p>
                <p><strong>Mov_data:</strong> {{ $movimentacao->mov_data }}</p>
            </div>
            <br>
        @endforeach
    </main>

@endsection