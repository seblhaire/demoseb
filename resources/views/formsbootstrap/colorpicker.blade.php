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

<h3>Color picker</h3>
@php
$color = Form::bsColorpicker([
  'id' => 'color', //name and  id
  'labeltext' => 'Color',
  'value' => '#ff0000' // value of default color
 ]);
@endphp
</code></p>
{!! Form::bsOpen(['id' => 'form_colorpicker', 'action' => route('formsbootstrap_processform'),  'ajaxcallback' => 'processform']) !!}
{!! $color !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsColorpicker([
  'id' => 'color', //name and  id
  'labeltext' => 'Color',
  'value' => '#ff0000' // value of default color
]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($color)) !!}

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