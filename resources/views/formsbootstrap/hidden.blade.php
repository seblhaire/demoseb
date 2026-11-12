@extends('layout')

@section('title', $title)
@section('description', "Demo site of Laravel package FormsBootstrap, developped by Sébastien L'haire")
@section('content')
<div class="row">
  <div class="col-sm-3">
      {!! $sidemenu !!}
  </div>
    <div class="col-sm-9">
      <h3>{{ $title }}</h3>
      @include('formsbootstrap.lead')

<h3>Hidden input</h3>
<pre><code>
@{!! Form::bsHidden([
  'id' => 'id', // field id and name
  'value' => 0 //default init value
]); !!}
</code></pre>
<p>Output:<br/><code>{!! htmlspecialchars(Form::bsHidden(['id' => 'id', 'value' => 0])) !!}</code></p>


</div>
</div>
@endsection
@section('js')
@endsection
@section('docreadyjs')
@endsection