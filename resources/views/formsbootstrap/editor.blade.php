@php
$editor = Form::bsEditor([
  'id' => 'text', //id of field submitted by form
  'labeltext' => 'Text', //label
  'value' => $content, // default content displayed in editor, html code
  'configvar' => 'editorConfig' // refers to above-defined js variable
]);
@endphp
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
<h3>Editor</h3>
{!! Form::bsOpen(['id' => 'form_editor', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
{!! $editor !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')
<br/>
<h4>Implementation</h4>
<pre><code>
&lt;script type="text/javascript"&gt;
// assigns default init values for editor
var editorConfig = Form::validateEditorParams([ //RichtextEditor values
	  'imageUpload' => false,
	  'fileUpload' => false,
	  'fonts' => false
  ],[ // replaces default editor labels
	  'linkText' => 'Link content'
]);
&lt;/script&gt;
@{!! Form::bsEditor([
  'id' => 'text', //id of field submitted by form
  'labeltext' => 'Text', //label
  'value' => $content, // default content displayed in editor, html code
  'configvar' => 'editorConfig' // refers to above-defined js variable
]); !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($editor)) !!}
&lt;script type="text/javascript"&gt;<br/>
var editorConfig = {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::validateEditorParams([
  'imageUpload' => false,
  'fileUpload' => false,
  'fonts' => false
],[
  'linkText' => 'Link content'
])))) !!};<br/>
$(document).ready(function(){<br/>
    $("#text").sebRichTextHelper(editorConfig);<br/>
    $("#text").data("sebrichtexthelper").loadContent('...');<br/>
});<br/>
&lt;/script&gt;
</code></p>
<br/>
<p>Click <a href="{!! route('menuutils', ['type' => 'editortab'])!!}">here</a> to get an example with several editors in same page, displayed in tabs.</p>
<br/>

</div>
</div>
@endsection
@section('js')
@include('formsbootstrap.processform')
var editorConfig = {!! Form::validateEditorParams([ //RichtextEdito values
          'imageUpload' => false,
          'fileUpload' => false,
          'fonts' => false
        ],[ // replaces default editor labels
        'linkText' => 'Link content'
]) !!};
@endsection
@section('docreadyjs')
@include('formsbootstrap.emptyresults')
{!! Form::printJs() !!}
@endsection