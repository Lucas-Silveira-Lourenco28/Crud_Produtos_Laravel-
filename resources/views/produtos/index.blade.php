@extends('layouts.app', ['title' => 'Produtos ativos'])

@section('content')
<div class="toolbar">
  <h1 class="title">Produtos ativos</h1>
  <div class="actions">
    <a class="btn" href="{{ route('produtos.desativados') }}">Ver desativados</a>
    <a class="btn btn--primary" href="{{ route('produtos.create') }}">Novo produto</a>
  </div>
</div>

<div class="card">
  <div class="form-card">
    <input class="input" placeholder="Pesquisar por código ou descrição…" data-search>
  </div>

  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Código</th>
          <th>Descrição</th>
          <th style="text-align:right;">Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse($produtos as $p)
          @php
            $hay = strtolower(($p->codigo ?? '').' '.($p->descricao ?? ''));
          @endphp
          <tr data-row data-haystack="{{ $hay }}">
            <td>{{ $p->id }}</td>
            <td><span class="badge">{{ $p->codigo }}</span></td>
            <td>{{ $p->descricao }}</td>
            <td style="text-align:right">
              <a class="btn" href="{{ route('produtos.edit', $p->id) }}">Editar</a>
              <button class="btn btn--danger"
                      data-open-modal
                      data-action="{{ route('produtos.destroy', $p->id) }}"
                      data-message="Desativar o produto {{ $p->codigo }}?">
                Desativar
              </button>
            </td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:#9aa3b2;padding:22px">Nenhum produto cadastrado.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
