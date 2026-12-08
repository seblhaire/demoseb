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

<h4>Dynamic table</h4>
<br/><br/>
{!! $oTable->printDiv() !!}
<br/>
<button type="button" class="btn btn-secondary" id="multiselectbtn">
    <em class="fas fa-search"></em> Test multiselect
</button>
<br/><br/>
<h4>Implementation</h4>
<p>In the code, some values are printed with Javascript command <code>console.log(data)</code>. Open developper console with <kbd>F12</kbd>, then click tab "Console"</p>
<p>In your controller create an instance of TableBuilderHelper and pass the variable to the view.</p>
<pre>
<code>
// init table object
$oTable = TableBuilderHelper::initTable('tabtest', route("tableload"), array(
  'itemsperpage' => 20,
  'eltsPerPageChngCallback' => 'eltspagechanged', // js function triggered when elements per page changed
  'aftertableload' => 'aftertableload', // js function: callback after table load
  'customprintdatacard' => 'cardcontent', // js callback function to build card
  'addselectline' => true, // add checkbox to select whole line and apply actions
  'usetrigger' => true, // use trigger to mark lines
), $request);
// add columns
$oTable->addColumn(TableBuilderHelper::initColumn('numeric', 'id', array(
  'title' => 'Id',
  'completetitle' => 'Employee id',
  'sortable' => true,
  'cardcontentclass' => 'boldcarditem'
)));
$oTable->addColumn(TableBuilderHelper::initColumn('data', 'lastname', array(
  'title' => 'Last name',
  'sortable' => true,
  'defaultOrder' => 'asc',
  'customAsc' => 'lastname:asc;firstname:asc', // sort columns
  'customDesc' => 'lastname:desc;firstname:desc'
)));
$oTable->addColumn(TableBuilderHelper::initColumn('data', 'firstname', array(
  'title' => 'First name'
)));
$oTable->addColumn(TableBuilderHelper::initColumn('date', 'birthday', array(
  'title' => 'Birth date',
  'format' => "yyyy-MM-dd", // date format in moment.js format
  'sortable' => true
)));
$oTable->addColumn(TableBuilderHelper::initColumn('image', 'avatar', array(
  'title' => 'Avatar',
  'tag' => 'img',
  'imgclass' => 'avatar',
)));
$oTable->addColumn(TableBuilderHelper::initColumn('mail', 'email', array(
  'title' => 'Email',
  'sortable' => true
)));
$oTable->addColumn(TableBuilderHelper::initColumn('link', 'homepage', array(
  'title' => 'Homepage',
  'sortable' => true
)));
$oTable->addColumn(TableBuilderHelper::initColumn('numeric', 'wage', array(
  'title' => 'Wages',
  'decimals' => 2,
  'thousandsep' => "'",
  'currency' => '€',
  'currencyposafter' => false, //currency symbol before amount
  'decimalsep' => '.'
)));
$oTable->addColumn(TableBuilderHelper::initColumn('status', 'hasparking', array(
  'title' => 'Parking?',
  'completetitle' => 'Rents a parking space',
  'aIcons' => array(
      "0" => array( // column value corresponding to icon
          'class' => 'fas fa-square',
          'title' => 'no',
          'style' => 'color:red'
      ),
      "1" => array(
          'class' => 'fas fa-square',
          'title' => 'yes',
          'style' => 'color:green'
      )
  )
)));
$oTable->addColumn(TableBuilderHelper::initColumn('checkbox', 'selected', array(
  'title' => 'HO',
  'completetitle' => 'Home office ?',
  'action' => 'checkboxclick' // js action triggered when cicking checkbox
)));
// actions
$oTable->addColumn(TableBuilderHelper::initColumn('action', 'actions', array(
  'actions' => array(
      [
          'em' => 'far fa-edit',
          'text' => 'Edit',
          'js' => "edit"
      ], 
      ['em' => 'fa fa-trash', 'text' => 'Effacer', 'js' => "del"]
  )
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
public function loadTable(App\Http\Requests\TablebuilderPostRequest $request)
{
  $test = new Tablecontent(); // inits database
  $oTable = TableBuilderHelper::initDataBuilder($request); // init table data builder object
  $oTable->setQuery($test); // passes Eloquent table object to data Builder
                            // builds a search function for search field
  $wherefn = function ($query) {
      $query->where('lastname', 'like', '%' . $this->searchTerm . '%')
          ->orwhere('firstname', 'like', '%' . $this->searchTerm . '%')
          ->orwhere('email', 'like', '%' . $this->searchTerm . '%');
  };
  // attach search function to databuilder
  $oTable->setSearchFunction($wherefn);
  // adds a field to data (dummy example)
  $oTable->addMethodToDisplay('selected', function ($test) {
      $collection = collect([
          0,
          1
      ]); // dummy example function to issue true or false
      return $collection->random();
  });
  //adds a field to data to set certain data line in red
  $oTable->addMethodToDisplay(config('tablebuilder.table.rowcontextualtrigger'), function ($user) {
      // set a special color for row where user has a big wage
      if ($user->wage > 13000) {
          return 'highlight-table';
      }
      return '';
  });
  // Adds a footer after table data, for example global figures, totals etc
  $oTable->setFooter('Total lines: ' . $test->count());
  // return data for table
  return $oTable->output();
}
</code>
</pre>
  </div>
</div>
@endsection
@section('js')
var multiselect = function(data){
    console.log('multiselect');
    console.log(data);
    console.log('multiselect end');
}
var checkboxclick = function(event){
    console.log('checkboxclick');
    console.log(event.data.elt.prop('checked'));
    console.log(event.data.content);
    console.log(event.data.index);
    console.log('checkboxclick end');

}
var edit = function(data){
  console.log('edit #' + data.id + ' ' + data.lastname + ' ' + data.firstname);
}
var del = function(data){
  console.log('delete #' + data.id);
}
var eltspagechanged = function(iNbPages){
  alert(iNbPages + ' selected')
}
var aftertableload = function(tableobject, data){
  console.log('aftertableload');
  console.log(tableobject);
  console.log(data);
  console.log('aftertableload end');
}
var cardcontent = function(data, tableobject, lineindex, trigger){
    let cardcontent = $('<div/>').addClass(tableobject.options.cardclass).attr('id', tableobject.tableid  + '_line_' + lineindex);
    let idspan = $('<span/>').addClass("TableBuilderCardId").append('Id: ' + data['id']);
    let chk = $('<span>').attr('id', tableobject.tableid + '_dataline_' + lineindex + '_chktd').addClass(tableobject.options.cardselector).append(tableobject.buildSelector(lineindex));
    let header = $('<div/>').addClass("card-header").append(chk).append(tableobject.columnnames['actions'].printData(data, lineindex)).append(idspan); 
    let body = $('<div/>').addClass('card-body');
    if (trigger != '') {
        if (data[trigger] != undefined) {
            body.addClass(data[trigger]);
        }
    }
    let title = $('<h5/>').addClass('card-title').append(tableobject.columnnames['avatar'].printData(data, lineindex)).
            append(
            'Name: ' 
            + tableobject.columnnames['lastname'].printData(data, lineindex) + ' '
            + tableobject.columnnames['firstname'].printData(data, lineindex)
    );
    body.append(title);
    body.append($('<div/>').append('Birth date: ' + tableobject.columnnames['birthday'].printData(data, lineindex)));
    body.append($('<div/>').append('Email: ').append(tableobject.columnnames['email'].printData(data, lineindex)));           
    body.append($('<div/>').append('Homepage: ').append(tableobject.columnnames['homepage'].printData(data, lineindex)));
    body.append($('<div/>').append('Wage: ').append(tableobject.columnnames['wage'].printData(data, lineindex)));
    body.append($('<div/>').append('Has parking: ').append(tableobject.columnnames['hasparking'].printData(data, lineindex)));
    body.append($('<div/>').append('Home office: ').append(tableobject.columnnames['selected'].printData(data, lineindex)));
    cardcontent.append(header).append(body);
    let card = $('<div/>').addClass(tableobject.options.cardcol).append(cardcontent);
    return card;
}
@endsection
@section('docreadyjs')
{!! $oTable->printJsInit() !!}
$('#multiselectbtn').on('click',  function(e){ {!! $oTable->buildAction('multiselect') !!} });
@endsection