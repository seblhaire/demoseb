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

<h3>Checkboxes and radio buttons</h3>
@php
$chk = Form::bsCheckbox([
  'name' => 'os', //name of checkboxes
  'values' => ['mac' => 'MacOs','windows' => 'Windows', 'linux' => 'Linux', 'vms' => 'Vms','unix' => 'Unix'], //values of checkboxes
  'checkedvalues' => ['vms', 'mac'], // array keys of selected values
  'mainlabel' => 'Operating system' // Label for checkboxes list
]);
$radio = Form::bsRadio([
  'name' => 'priority',
  'values' => ['lowest' => 'Lowest','low' => 'Low', 'medium' => 'Medium', 'high' => 'High','highest' => 'Highest'],
  'checkedvalue' => 'medium',  //since only one radio button can be selected, string value
  'mainlabel' => 'Priority'
]);
$chk2 = Form::bsCheckbox([
  'name' => 'languages',
  'values' => ['en' => 'English', 'fr' => 'Français', 'de' => 'Deutsch', 'it' => 'Italiano', 'es' => 'Español', 'pt' => 'Português'],
  'mainlabel' => 'Languages',
  'checkedvalues' => ['fr'],
  'switch' => true, // Bootstrap switch values
  'required' => true // at least one value must be selected
]);
$chk3 = Form::bsCheckbox([
  'name' => 'conditions',
  'values' => ['accepted' => 'I agree to terms and conditions'],
  'required' => true,
  'invalid-feedback' => "You must agree before submitting." // this message will be displayed if no value selected
]);
@endphp
<br/><br/>
{!! Form::bsOpen(['id' => 'form_checkbox', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! $chk  !!}
{!! $radio !!}
{!! $chk2 !!}
{!! $chk3 !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsCheckbox([
  'name' => 'os', //name of checkboxes
  'values' => ['mac' => 'MacOs','windows' => 'Windows', 'linux' => 'Linux',
      'vms' => 'Vms','unix' => 'Unix'], //values of checkboxes
  'checkedvalues' => ['vms', 'mac'], // array keys of selected values
  'mainlabel' => 'Operating system' // Label for checkboxes list
]) !!}
@{!! Form::bsRadio([
  'name' => 'priority',
  'values' => ['lowest' => 'Lowest','low' => 'Low', 'medium' => 'Medium', 'high' => 'High','highest' => 'Highest'],
  'checkedvalue' => 'medium',  //since only one radio button can be selected, string value
  'mainlabel' => 'Priority'
]) !!}
@{!! Form::bsCheckbox([
  'name' => 'languages',
  'values' => ['en' => 'English', 'fr' => 'Français', 'de' => 'Deutsch', 'it' => 'Italiano',
        'es' => 'Español', 'pt' => 'Português'],
  'checkedvalues' => ['fr'],
  'mainlabel' => 'Languages',
  'switch' => true, // Bootstrap switch values
  'required' => true // at least one value must be selected
]) !!}
@{!! Form::bsCheckbox([
  'name' => 'conditions',
  'values' => ['accepted' => 'I agree to terms and conditions'],
  'required' => true,
  'invalid-feedback' => "You must agree before submitting." // this message will be displayed
                                                            //if no value selected
]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($chk)) !!}
{!! nl2br(htmlspecialchars($radio)) !!}
{!! nl2br(htmlspecialchars($chk2)) !!}
{!! nl2br(htmlspecialchars($chk3)) !!}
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