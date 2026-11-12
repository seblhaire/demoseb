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

@php
$t = Form::bsTextarea(['id' => 'text', 'labeltext' => 'Text']);
@endphp
<h3>Textarea</h3>
<br/>
{!! Form::bsOpen(['id' => 'form_textarea', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! $t !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/><br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsTextarea(['
  id' => 'text', // field id and name
  'labeltext' => 'Text' // field label
]); !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($t)) !!}
</code></p>

</div>
</div>
@endsection
@section('js')
@include('formsbootstrap.processform')
@endsection
@section('docreadyjs')
@include('formsbootstrap.emptyresults')
{!! Form::printJs() !!}
@endsection