@extends('layout')

@section('title', $title)
@section('description', "Demo site of Laravel package TableBuilder ,developped by Sébastien L'haire")
@section('content')
<div class="row">
    <div class="col-sm-3">
      {!! $sidemenu !!}
    </div>
    <div class="col-sm-9">
<h3>{{ $title }}</h3>
@include('tables.lead')

<h4>Table inited with static data, no pagination, no search</h4>
{!! $oTable->printDiv() !!}
<br/><br/>
<h4>Implementation</h4>
<p>Controller method for view</p>
<p>In your controller create an instance of TableBuilderHelper and pass the variable to the view.</p>
<pre>
<code>
$oTable = TableBuilderHelper::initTable('tabtest3', route("tableload2"), array(
    'itemsperpage' => 0,
    'searchable' => false,
    'showcardmode' => false,
));
$oTable->addColumn(TableBuilderHelper::initColumn('data', 'country', array(
    'title' => 'Country'
)));
$oTable->addColumn(TableBuilderHelper::initColumn('data', 'code', array(
    'title' => 'Code'
)));
return view('template', ['oTable' => $oTable]);
</code>
</pre>
<p>Insert following in blade template:</p>
<ul>
<li>where you need table output: <code>@{!! $oTable->printDiv() !!}</code></li>
<li>inside Js code in a <code>$(document).ready({ })</code> clause: <code>@{!! $oTable->printJs() !!}</code></li>
</ul>
<p>Controller method for data:</p>
<pre>
<code>
public function loadTable2(Seblhaire\TableBuilder\Requests\TableDataBuilderRequest $request)
{
    $oTable = TableBuilderHelper::initDataBuilder($request);
    // gets static data and builds datas
    $countries = Countries::getList();
    shuffle($countries);
    foreach ($countries as $item) {
        $oTable->addLine($item);
    }
    // builds a search function for search field
    $wherefn = function ($data) {
        return (mb_stripos($data['code'], $this->searchTerm) !== false) ||
            (mb_stripos($data['country'], $this->searchTerm) !== false);
    };
    // attach search function to databuilder
    $oTable->setSearchFunction($wherefn);
    // return data for table
    return $oTable->output();
}
</code>
</pre>

  </div>
</div>
@endsection
@section('js')
@endsection
@section('docreadyjs')
{!! $oTable->printJsInit() !!}
@endsection