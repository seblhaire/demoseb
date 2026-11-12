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

<h4>Simple uploader without drag and drop</h4>
<p>This example has drag and drop disabled. Button is hidden after a while
since users can only upload a single file. All you need to know about file processing
available <a href="{{ route('uploader', ['type' => 'functions'])}}">here</a>.</p>
<br/><br/>
{!! $uploader->printDiv() !!}
@include('uploader.results')
<br/><br/>
<h4>Implementation</h4>
<p>In your controller create an instance of UploaderHelper and pass the variable to the view.</p>
<pre>
<code>
$uploader = UploaderHelper::init(
  'uploaderdiv2', //uploader id
  'Uploader', //label
  route('fileupload'), // route for file prodessing
  [
    'draggable' => false, // drag and drop disabled
    'acceptable_mimes' => $acceptable, // comma-separated list of valid extensions
    'maxfilesizek' => 1024, // max file size
    'path' => '/uploads', // folder in storage where files must be uploaded
    'storagename' => 'public', // file storage
    'afteruploadfn' => 'writeinupres',  //callback after file upload success (here it puts results in above text area)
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