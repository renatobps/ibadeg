@extends('layouts.app')
@section('title','Configurar aulas')
@section('page_title','Configurar aulas')
@section('content')
<a class="back-link" href="{{ route('subject.index') }}">← Voltar às disciplinas</a>
<div class="page-heading">
    <span class="eyebrow">CONFIGURAR AULAS</span>
    <h1>{{ $subject->title }}</h1>
    <p>No Google Drive, copie o link do arquivo de vídeo e confira se os alunos têm permissão para assistir. As alterações ficam disponíveis assim que você salvar.</p>
</div>
<section class="card">
    <h2>Adicionar aula {{ count($videos)+1 }}</h2>
    <form method="post" action="{{ route('admin.lessons.save',$subject) }}">
        @csrf
        <label for="new-video">Link do Google Drive</label>
        <input id="new-video" class="input" type="url" name="link" required placeholder="https://drive.google.com/file/d/…/view" value="{{ old('lesson') ? '' : old('link') }}">
        <button class="btn">Adicionar aula</button>
    </form>
</section>
<div class="section-heading"><h2>Aulas cadastradas</h2><span class="pill neutral">{{ count($videos) }} vídeos</span></div>
@foreach($videos as $video)
    <section class="card">
        <div class="section-heading">
            <h2>Aula {{ sprintf('%02d',$loop->iteration) }}</h2>
            <a class="text-link" href="{{ route('subject.show',[$subject,'aula'=>$loop->iteration]) }}">Ver no player →</a>
        </div>
        <form method="post" action="{{ route('admin.lessons.save',[$subject,$loop->iteration]) }}">
            @csrf
            <input type="hidden" name="lesson" value="{{ $loop->iteration }}">
            <label for="video-{{ $loop->iteration }}">Link do Google Drive</label>
            <input id="video-{{ $loop->iteration }}" class="input" type="url" name="link" required
                value="{{ old('lesson') == $loop->iteration ? old('link') : 'https://drive.google.com/file/d/'.$video.'/view' }}">
            <button class="btn secondary">Salvar link da aula {{ $loop->iteration }}</button>
        </form>
    </section>
@endforeach
@endsection
