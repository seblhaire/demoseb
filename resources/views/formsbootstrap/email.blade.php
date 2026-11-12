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

<h3>Email input</h3>
{!! Form::bsOpen(['id' => 'form_email', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
@php
$email = Form::bsEmail(); 
$email2 =  Form::bsEmail([
  'id' => 'email2', //field
  'name' => 'email2', // required if different from 'email'
  'labeltext' => 'E-mail 2',
  'required' => true // value will be validated on submit
]); 
@endphp
{!! $email !!}
{!!  $email2!!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::email(); !!}
@{!! Form::bsEmail([
  'id' => 'email2', //field
  'name' => 'email2', // required if different from 'email'
  'labeltext' => 'E-mail 2',
  'required' => true // value will be validated on submit
]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($email)) !!}
{!! nl2br(htmlspecialchars($email2)) !!}
&lt;script type="text/javascript"&gt;<br/>
$(document).ready(function(){<br/>
    {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('email')))) !!}<br/>
    {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('email2')))) !!}<br/>
});<br/>
&lt;/script&gt;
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