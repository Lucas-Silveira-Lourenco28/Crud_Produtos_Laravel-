@extends('layouts.app', ['title' => 'Produtos desativados'])

@section('content')
<div class="toolbar">
  <h1 class="title">Produtos desativados</h1>
  <div class="actions">
    <a class="btn" href="{{ route('produtos.index') }}">Voltar para ativos</a>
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
          <th>Data desativação</th>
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
            <td>{{ optional($p->deleted_at)->format('Y-m-d H:i:s') }}</td>
            <td style="text-align:right;">
              
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" style="text-align:center;color:#9aa3b2;padding:22px">
              Nenhum produto desativado.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
