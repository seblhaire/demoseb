@extends('layout')
@section('title', $title)
@section('description', "Demo site of Laravel package MenuUtils, developped by Sébastien L'haire")
@section('content')
<div class="row">
  <div class="col-sm-3">
      {!! $sidemenu !!}
    </div>
    <div class="col-sm-9">
      <h3>{{ $title }}</h3>
@include('menus.lead')
<!-- page to be inserted in main demo page-->
<h5>Tabs with view content</h5>
<p>Here we build tabs, where tab content is defined by Laravel Blade templates. In your controller, define a variable this way and pass variable to the view parameters:</p>
<br/>
{!! $element !!}
<br/>
<h4>Implementation</h4>
<pre><code>
$element = TabUtils::init('tabs-2',  // main tab id
[
  'current' => 'tab5', // sets current ative element
  'tabs' => [ // sets tabs elements
    'tab5' => [ // array key is the tab element's id. Be sure to define an id not used elsewhere in doc
      'title' => 'Tabs 1', // label of tab element
      'view' => 'tabs.tabcontent', // path of blade template
      'viewparams' => [ // parameters to be passed to view
        'title' => 'Tabs 1 content',
      ],
    ],
...
  ]
]);
return view('template', ['element' => $element]);
</code></pre>
<p>Then just insert the variable in the appropriate section in your view: <code>@{!! $element !!}</code></p>
<br/>
</div>
</div>
@endsection
