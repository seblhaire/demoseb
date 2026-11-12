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

<h3>Text and number input</h3>
<br/>
{!! Form::bsOpen(['id' => 'form_text', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! Form::bsText(['id' => 'text1', 'labeltext' => 'Text 1']); !!}
{!! Form::bsText(['id' => 'text2', 'labeltext' => 'Text 2', 'required' => true]); !!}
{!! Form::bsNumber(['id' => 'number', 'labeltext' => 'Number', 'required' => true]); !!}
{!! Form::bsNumber(['id' => 'number2', 'labeltext' => 'Number 2', 'value' => 5, 'attributes' => ['min' => 0, 'max' => 10], 'helptext' => 'Please enter a number between 0 and 10','required' => true]); !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/><br/>
<h4>Implementation</h4>
<pre><code>
@{!! Form::bsText([
  'id' => 'text1', //field name and id
  'labeltext' => 'Text 1' // field label
]); !!}
@{!! Form::bsText([
  'id' => 'text2',
  'labeltext' => 'Text 2',
  'required' => true // mandatory field
]); !!}
@{!! Form::bsNumber([
  'id' => 'number',
  'labeltext' => 'Number',
  'required' => true
]); !!}
@{!! Form::bsNumber([
  'id' => 'number2',
  'labeltext' => 'Number 2',
  'value'=> 5, // init value
  'attributes' => ['min' => 0, 'max' => 10], // array of additional field attributes
  'helptext' => 'Please enter a number between 0 and 10', // help text displayed below field
  'required' => true
]); !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars(Form::bsText(['id' => 'text1', 'labeltext' => 'Text 1']))) !!}<br/>
{!! nl2br(htmlspecialchars(Form::bsText(['id' => 'text2', 'labeltext' => 'Text 2', 'required' => true]))) !!}<br/>
{!! nl2br(htmlspecialchars(Form::bsNumber(['id' => 'number', 'labeltext' => 'Number', 'required' => true]))) !!}<br/>
{!! nl2br(htmlspecialchars(Form::bsNumber(['id' => 'number2', 'value' => 5, 'labeltext' => 'Number 2', 'attributes' => ['min' => 0, 'max' => 10], 'helptext' => 'Please enter a number between 0 and 10','required' => true]))) !!}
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