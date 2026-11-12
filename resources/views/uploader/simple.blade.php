@extends('layout')

@section('title', $title)
@section('description', "Demo site of Laravel package Uploader, developped by Sébastien L'haire")
@section('content')
<div class="row">
    <div class="col-sm-3">
      {!! $sidemenu !!}
    </div>
    <div class="col-sm-9">
<h3>Uploader</h3>
@include('uploader.lead')
<h4>Simple uploader</h4>
<p>This uploader simply uploads files and then displays result in a series of <code>&lt;div&gt;</code>. Files are renamed after a file pattern.
  All you need to know about file processing available <a href="{{ route('uploader', ['type' => 'functions'])}}">here</a>.</p>
{!! $uploader->printDiv() !!}
@include('uploader.results')
<br/><br/>
<h4>Implementation</h4>
<p>In your controller create an instance of UploaderHelper and pass the variable to the view.</p>
<pre>
<code>
$uploader =  UploaderHelper::init(
  'uploaderdiv', //label
  'Uploader', //label
  route('fileupload'), // route for file prodessing
  [
    'acceptable_mimes' => $acceptable,  // comma-separated list of valid extensions
    'maxfilesizek' => 1024, // max file size
    'path' => '/uploads', // folder in storage where files must be uploaded
    'storagename' => 'public', // file storage
    'filepattern' => 'test', // pattern to name files
    'rename' => true, // new name is generated if
    'multiple' => true, // multiple files can be uploaded
    'afteruploadfn' => 'writeinupres', //callback after file upload success (here it puts results in above text area)
  ]
);
return view('template', ['uploader' => $uploader]);
</code>
</pre>
@include('uploader.code')
  </div>
</div>
@endsection
@section('docreadyjs')
{!! $uploader->printJsInit() !!}
@endsection