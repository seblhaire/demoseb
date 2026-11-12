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

<h3>Range</h3>
@php
$range = Form::bsRange([
  'id' => 'range', // field id and name
  'labeltext' => 'Range', //field label
  'min' => 0, // min value
  'max' => 10, //max value
  'value' => "3", //defaut value
  'required' => true
]);
@endphp
{!! Form::bsOpen(['id' => 'form_range', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! $range !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/><br/>
<pre><code>
@{!! Form::bsRange([
  'id' => 'range', // field id and name
  'labeltext' => 'Range', //field label
  'min' => 0, // min value
  'max' => 10, //max value
  'value' => "3", //defaut value
  'required' => true
]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($range)) !!}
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