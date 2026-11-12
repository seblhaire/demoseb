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

<h3>Select</h3>
@php
$sel1 = Form::bsSelect(['name' => 'priority', 'labeltext' => 'Priority', 'values' => ['lowest' => 'Lowest','low' => 'Low', 'medium' => 'Medium', 'high' => 'High','highest' => 'Highest'], 'default' => 'medium']);
$sel2 =  Form::bsSelect(['name' => 'os', 'labeltext' => 'Operating system', 'values' => ['mac' => 'MacOs','windows' => 'Windows', 'linux' => 'Linux', 'vms' => 'Vms','unix' => 'Unix'], 'default' => 'linux,mac', 'multiple' => true, 'required' => true])
@endphp
<br/>
{!! Form::bsOpen(['id' => 'form_select', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! $sel1 !!}
{!! $sel2 !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/><br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsSelect([
  'name' => 'priority', // name returned to form
  'labeltext' => 'Priority',
  'values' => ['lowest' => 'Lowest','low' => 'Low', 'medium' => 'Medium','high' => 'High','highest' => 'Highest'], //values
  'default' => 'medium' // key of default value
]) !!}
@{!! Form::bsSelect([
  'name' => 'os',
  'labeltext' => 'Operating system',
  'values' => ['mac' => 'MacOs','windows' => 'Windows', 'linux' => 'Linux', 'vms' => 'Vms','unix' => 'Unix'],
  'default' => 'linux,mac',
  'multiple' => true // multiple values field
  'required' => true
]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($sel1)) !!}
{!! nl2br(htmlspecialchars($sel2)) !!}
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