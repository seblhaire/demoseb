@extends('layout')

@section('title', $title)
@section('description', "Demo site of Laravel package Tagsinput, developped by Sébastien L'haire")
@section('content')
<div class="row">
  <div class="col-sm-3">
      {!! $sidemenu !!}
    </div>
    <div class="col-sm-9">
<h3>Tags input</h3>
@include('tags.lead')
<h3>Example 2: tags list with pre-existing tags</h3>
<p>In this example, we pre-add elements in tag list. This will be useful to update existing entries in tables. We also change default tag style by
  inserting a class name in a special field 'tagclass'.</p>
<form id="fakeform">
{!! $tagszone->printDiv() !!}
<h3>Results</h3>
<div class="form-group">
<label>List outputs</label>
<textarea class="form-control" id="result" name="result" style="height:500px"></textarea>
</div>
</form>
<br/><br/>
<h4>Implementation</h4>
<p>In your controller create an instance of TagsinputHelper and pass the variable to the view.</p>
<pre>
<code>
$tagszone = TagsinputHelper::init(
  "tagzone2",
  'Countries',
  route('autocompletesearch'),
  [
    'id_included' => false, // id field is not added in autocompleter list result
  ],
  [
    'tagaddcallback' => 'showlist', // callback functions called after tag is addded
    'tagremovecallback' => 'showlist',
    'showaddbutton' => false, // add button not shown
    'tagclass' => 'bg-success', // change badge style
  ]
);
return view('template', ['tagszone' => $tagszone]);
</code></pre>
<p>Insert following in blade template:</p>
<ul>
<li>where you need table output: <code>@{!! $tagszone->printDiv() !!}</code></li>
<li>inside Js code in a <code>$(document).ready({ })</code> clause: <code>@{!! $tagszone->printTagInputInit() !!}</code></li>
<li>inside Js current code: <code>@{!! $tagszone->printAcCallback() !!}</code></li>
</ul>
<p>Callback functions have the following signature: <code>function(tag, data, object)</code>. Tags can be inserted as follows:
  <code>@{!! $tagszone->printAddToList("[{id:'CH', taglabel:'CH: Switzerland'},{id:'FR', taglabel:'FR: France'},{id:'GD', taglabel:'GD: Groland', tagclass:'bg-danger'}]")!!}</code>.
Here is the result printed in your page:</p>
<pre>
<code>
&lt;script type="text/javascript"&gt;
  $(document).ready(function() {
    {!! $tagszone->printAddToList("[{id:'CH', taglabel:'CH: Switzerland'},{id:'FR', taglabel:'FR: France'},{id:'GD', taglabel:'GD: Groland', tagclass:'bg-danger'}]")!!};
  });
&lt;/script&gt;
</code>
</pre>
</div>
</div>
@endsection
@section('js')
@include('tags.commonscripts')
$('#fakeform').on('submit', function(e){ e.preventDefault();});
{!! $tagszone->printAcCallback() !!}
@endsection
</div>
@section('docreadyjs')
{!! $tagszone->printTagInputInit() !!}
{!! $tagszone->printAddToList("[{id:'CH', taglabel:'CH: Switzerland'},{id:'FR', taglabel:'FR: France'},{id:'GD', taglabel:'GD: Groland', tagclass:'bg-danger'}]")!!};
@endsection