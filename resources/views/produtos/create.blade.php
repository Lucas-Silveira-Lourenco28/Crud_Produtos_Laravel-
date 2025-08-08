@extends('layouts.app', ['title' => 'Novo produto'])

@section('content')
<div class="toolbar">
  <h1 class="title">Cadastrar produto</h1>
  <div class="actions">
    <a class="btn" href="{{ route('produtos.index') }}">Voltar</a>
  </div>
</div>

<div class="card form-card">
  @if ($errors->any())
    <div class="badge" style="border-color:#4d2d2d;background:#2a1313;color:#f5c2c7">
      <strong>Erros:</strong>
      <ul style="margin:0;padding-left:18px">
        @foreach ($errors->all() as $erro)
          <li>{{ $erro }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('produtos.store') }}" class="grid grid--2" style="margin-top:8px">
    @csrf
    <div>
      <label>Código</label>
      <input class="input" name="codigo" maxlength="30" value="{{ old('codigo') }}">
    </div>
    <div>
      <label>Descrição</label>
      <input class="input" name="descricao" maxlength="60" value="{{ old('descricao') }}">
    </div>

    <div class="actions" style="grid-column:1/-1;margin-top:8px">
      <a href="{{ route('produtos.index') }}" class="btn">Cancelar</a>
      <button class="btn btn--primary" type="submit">Salvar</button>
    </div>
  </form>
</div>
@endsection
