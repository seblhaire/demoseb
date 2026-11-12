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
<h3>Form</h3>
@php
$start = Form::bsOpen([
  'id' => 'form_form', //form id
  'action' => route('formsbootstrap_processform'), //url where form is submitted to
  'ajaxcallback' => 'processform',
  'additionalbuttons' => [['id' => 'form_form_cancelbtn', 'class' => 'btn btn-secondary', 'value' => 'Cancel']]
]);
@endphp
{!! $start !!}
{!! Form::bsClose() !!}
<br><br>
@include('formsbootstrap.result')
<br/><br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsOpen([
  'id' => 'form_form', //form id
  'ajaxcallback' => 'processform',
  'action' => route('formsbootstrap_processform'), //url where form is submitted to
  'additionalbuttons' => [['id' => 'form_form_cancelbtn', 'class' => 'btn btn-secondary', 'value' => 'Cancel']]
]) !!}
@{!! Form::bsClose() !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($start)) !!}
{!! htmlspecialchars(Form::bsClose()) !!}<br/>
&lt;script type="text/javascript"&gt;<br/>
$(document).ready(function(){<br/>
  {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('form_form')))) !!}<br/>
  $('#form_form_cancelbtn').on('click', function(e){ alert("cancel clicked"); });<br/>
});<br/>
&lt;/script&gt;
</code><br/>
In this example, elements are generated and added to form. Hidden input with CSRF token is added automatically. By default, submit button is added. Here we also add
cancel button. And finally a result zone is added and used to display success message or error messages. See package documentation for details.  
</p>

</div>
</div>
@endsection
@section('js')
@include('formsbootstrap.processform')
@endsection
@section('docreadyjs')
@include('formsbootstrap.emptyresults')
{!! Form::printJs() !!}
$('#form_form_cancelbtn').on('click', function(e){ alert("cancel clicked"); });
@endsection