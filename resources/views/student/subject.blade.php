@extends('layouts.app')
@section('title',$subject->title)
@section('page_title','Disciplina '.sprintf('%02d',$subject->number))
@section('content')
@php $limit=$subject->limitFor(auth()->user());$ongoing=$attempts->firstWhere('status','in_progress'); @endphp
<a class="back-link" href="{{ route('subject.index') }}">← Voltar às disciplinas</a><div class="page-heading"><span class="eyebrow">DISCIPLINA {{ sprintf('%02d',$subject->number) }} / 21</span><h1>{{ $subject->title }}</h1><p>Dedique um tempo à leitura da apostila antes de iniciar sua avaliação.</p></div>
@if($videos)
<section class="card lesson-room" id="aulas">
    <div>
        <button class="lesson-play" type="button" aria-haspopup="dialog" aria-controls="lesson-player" hidden>
            <span aria-hidden="true">▶</span> Assistir à aula {{ $lesson }}
        </button>
        <dialog id="lesson-player" aria-label="{{ $subject->title }} — Aula {{ $lesson }}" open>
            <form method="dialog">
                <strong>Aula {{ $lesson }} de {{ count($videos) }}</strong>
                <button class="btn secondary">Voltar às aulas ×</button>
            </form>
            <iframe title="{{ $subject->title }} — Aula {{ $lesson }}" src="https://drive.google.com/file/d/{{ $videos[$lesson-1] }}/preview" loading="lazy" allow="fullscreen; picture-in-picture; autoplay; encrypted-media" allowfullscreen></iframe>
        </dialog>
        <div class="section-heading">
            <strong>Aula {{ $lesson }} de {{ count($videos) }}</strong>
            <a class="text-link" href="https://drive.google.com/file/d/{{ $videos[$lesson-1] }}/view" target="_blank" rel="noopener">Abrir no Drive ↗</a>
        </div>
    </div>
    <div>
        <h2>Videoaulas</h2>
        <nav aria-label="Aulas da disciplina">
            @foreach($videos as $video)
                <a href="{{ route('subject.show',[$subject,'aula'=>$loop->iteration]) }}#aulas" @if($loop->iteration===$lesson) aria-current="step" @endif>
                    <span>▶ &nbsp; Aula {{ sprintf('%02d',$loop->iteration) }}</span>
                    @if($loop->iteration===$lesson)<small>Selecionada</small>@endif
                </a>
            @endforeach
        </nav>
        @if(auth()->user()->isAdmin())
            <a class="btn full" href="{{ route('admin.lessons',$subject) }}">Configurar aulas</a>
        @else
        <p class="small">Concluir os estudos não substitui a aprovação na prova.</p>
        @if($completed)
            <span class="pill good"><x-icon name="check" /> Disciplina concluída</span>
        @elseif($subject->active)
            <form method="post" action="{{ route('subject.complete',$subject) }}">@csrf
                <button class="btn full"><x-icon name="check" /> Concluir disciplina</button>
            </form>
        @endif
        @endif
    </div>
</section>
@endif
<div class="two-column"><section class="card material-card"><span class="round-icon"><x-icon name="book" /></span><h2>Sua apostila</h2><p>Use a apostila para acompanhar as aulas. Leia com atenção, faça suas anotações e revise quando precisar.</p>@if(auth()->user()->canStudy())<a class="btn" href="{{ route('subject.material',[$subject,'livro']) }}" target="_blank" rel="noopener">Abrir apostila <x-icon name="book" /></a><a class="text-link" href="{{ route('subject.material',[$subject,'prova']) }}" target="_blank" rel="noopener">Consultar a prova original em PDF</a>@else<div class="locked"><x-icon name="lock" /> Material disponível após a liberação do acesso.</div>@endif</section>
@unless(auth()->user()->isAdmin())
<section class="card"><span class="eyebrow">AVALIAÇÃO DE APRENDIZAGEM</span><h2>Pronto para fazer a prova?</h2><p>As respostas são salvas durante o preenchimento. Ao enviar, a tentativa será registrada no seu histórico.</p><dl class="info-list"><dt>Tentativas iniciadas</dt><dd>{{ $attempts->count() }} de {{ $limit }}</dd><dt>Nota mínima</dt><dd>{{ number_format($subject->course->passing_grade,2,',','.') }} / 10</dd><dt>Questões abertas</dt><dd>Correção pela administração</dd></dl>
@if(auth()->user()->canStudy() && ($ongoing || $attempts->count()<$limit))<form method="post" action="{{ route('subject.start',$subject) }}">@csrf<button class="btn full">{{ $ongoing?'Continuar minha prova':'Iniciar prova' }} <x-icon name="arrow" /></button></form>@elseif(!auth()->user()->canStudy())<div class="locked"><x-icon name="lock" /> Aguarde a liberação do administrador.</div>@else<div class="alert warning">Limite de tentativas atingido. Solicite nova liberação à administração.</div>@endif<small class="muted">Abrir uma nova prova conta como tentativa. Você pode retornar à mesma prova enquanto ela não for enviada.</small></section>
@endunless
</div>
@unless(auth()->user()->isAdmin())
<section class="card"><div class="section-heading"><h2>Minhas tentativas</h2><span class="pill neutral">{{ $attempts->count() }} registro(s)</span></div>@include('partials.attempts',['attempts'=>$attempts,'showStudent'=>false])</section>
@endunless
@endsection
