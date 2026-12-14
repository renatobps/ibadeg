@extends('layouts.app')
@section('title','Disciplinas')
@section('page_title','Disciplinas')
@section('content')
<div class="page-heading">
    <span class="eyebrow">PLANO DE ESTUDOS</span>
    <h1>Disciplinas</h1>
    @if(auth()->user()->isAdmin())
        <p>Escolha uma disciplina para assistir às aulas ou configurar os links dos vídeos.</p>
    @else
    <p>{{ $completed->count() }} de {{ $subjects->count() }} concluídas · Acompanhe suas notas no histórico.</p>
    @endif
</div>
<div class="subject-grid">
    @foreach($subjects as $subject)
        <article class="subject-card">
            <div class="subject-card-top">
                <span class="subject-number">{{ sprintf('%02d',$subject->number) }}</span>
                @if(!$subject->active)
                    <span class="pill neutral">Indisponível</span>
                @elseif($completed->contains($subject->id))
                    <span class="pill good"><x-icon name="check" /> Concluída</span>
                @endif
            </div>
            <h3>@if($subject->active)<a href="{{ route('subject.show',$subject) }}">{{ $subject->title }}</a>@else{{ $subject->title }}@endif</h3>
            <p>Videoaulas · Apostila e prova em PDF</p>
            @if(auth()->user()->isAdmin())
                <div class="subject-card-bottom">
                    <a href="{{ route('subject.show',$subject) }}">Visualizar</a>
                    <a href="{{ route('admin.lessons',$subject) }}">Configurar aulas</a>
                </div>
            @elseif($subject->active)
                <div class="subject-card-bottom">
                    @if(auth()->user()->canStudy())
                        <a href="{{ route('subject.material',[$subject,'livro']) }}" target="_blank" rel="noopener">Apostila PDF</a>
                    @else
                        <span>Acesso restrito</span>
                    @endif
                    <a href="{{ route('subject.show',$subject) }}">Acessar <x-icon name="arrow" /></a>
                </div>
            @endif
        </article>
    @endforeach
</div>
@endsection
