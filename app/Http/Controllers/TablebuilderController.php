<?php

namespace App\Http\Controllers;

use Seblhaire\TableBuilder\Facades\TableBuilderHelper;
use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;
use Seblhaire\MenuAndTabUtils\Facades\MenuUtils;

use App\Models\Tablecontent;
use App\Utils\Countries;

use Carbon\Carbon;
use Seblhaire\DateRangePickerHelper\Facades\DateRangePickerHelper;
use App\Http\Requests\TablebuilderGetRequest;
use App\Http\Requests\TablebuilderPostRequest;

class TablebuilderController extends Controller
{
  /**
   * Controller to display example tables in a page
   *
   * @return View
   */
  public function index(TablebuilderGetRequest $request, $type = 'dynamic')
  {
    //dd($request->validated());
    $datepicker = null;
    if ($type == 'dynamic'){
      // Fist table: contains every column type. Retrieves data from a database contained in memory
      $oTable = TableBuilderHelper::initTable('tabtest', route("tableload"), array(
          'updateurl' => true,
          'itemsperpage' => 20,
          'eltsPerPageChngCallback' => 'eltspagechanged', // js function triggered when elements per page changed
          'aftertableload' => 'aftertableload', // js function: callback after table load
          'customprintdatacard' => 'cardcontent', // js callback function to build card
          'addselectline' => true,
          'buildfilters' => true,
          'paramsFunction' => 'doParams',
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
              ['em' => 'fa fa-trash', 'text' => 'Effacer article', 'js' => "del"]
          )
      )));
      $start = new Carbon('6 days ago');
      $end = new Carbon;
      $max = $end;
      $min = null;
      $calId = 'tableCal';
      $initstart = $start->format(config('daterangepickerhelper.default.carboninputdate'));;
      $initend = $end->format(config('daterangepickerhelper.default.carboninputdate'));;
      $datepicker = DateRangePickerHelper::init($calId, $start, $end, $min, $max, [
        'formlabel' => 'Dates:',
        'drops' => 'down',
         'apply.daterangepicker' => $oTable->outputReload()
      ]);
    }
    else if ($type == 'static'){
      // Second table. Gets static data that can be sorted, paginated and filtered by search criteria
      $oTable = TableBuilderHelper::initTable('tabtest2', route("tableload2"), []);
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'country', array(
          'title' => 'Country',
          'sortable' => true,
          'defaultOrder' => 'asc',
      )));
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'code', array(
          'title' => 'Code',
          'sortable' => true
      )));
    }
    else if ($type == 'staticsimple'){
      // Second table. Gets all static data without search criteria nor paginations
      $oTable = TableBuilderHelper::initTable('tabtest3', route("tableload2"), array(
          'itemsperpage' => 0,
          'searchable' => false
      ));
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'country', array(
          'title' => 'Country'
      )));
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'code', array(
          'title' => 'Code'
      )));
    }
    $sidemenu = MenuUtils::init('table-menu', [
      'ulclass' => 'nav flex-column sidemenu',
      'menu' => [
        'dynamic-menu' => [
          'title' => 'Dynamic data table',
          'target' => route('tablebuilder', ['type' => 'dynamic'])
        ],
        'static-menu' => [
          'title' => 'Static data table',
          'target' => route('tablebuilder', ['type' => 'static'])
        ],
        'staticsimple-menu' => [
          'title' => 'Static data simple table',
          'target' => route('tablebuilder', ['type' => 'staticsimple'])
        ],
      ]
    ]);

    return view('tables.' . $type, array(
        'title' => 'Table builder',
        'type' => $type,
        'mainmenu' => $this->mainmenu->setCurrent('packages-topmenu'),
        'rightmenu' => $this->rightmenu,
        'oTable' => $oTable,
        'sidemenu' => $sidemenu->setCurrent($type . "-menu"),
        'datepicker' => $datepicker
    ));
  }

  /**
   * builds table data for dynamic tables
   *
   * @param TableDataBuilderRequest $request
   *            request object sent to controller
   * @return Json object
   */
  public function loadTable(TablebuilderPostRequest $request)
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
      // adds a field to data to set certain data line in red
      $oTable->addMethodToDisplay(config('tablebuilder.table.rowcontextualtrigger'), function ($user) {
          // set a special color for row where user has a big wage
          if ($user->wage > 13000) {
              return 'highlight-table';
          }
          return '';
      });
      // Adds a footer after table data, for example global figures, totals etc
      $oTable->setFooter('This is my footer');
      // return data for table
      return $oTable->output();
  }

  /**
   * builds table data for static tables
   *
   * @param TableDataBuilderRequest $request
   *            request object sent to controller
   * @return Json object
   */
  public function loadTable2(TableDataBuilderRequest $request)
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
          return (mb_stripos($data['code'], $this->searchTerm) !== false) || (mb_stripos($data['country'], $this->searchTerm) !== false);
      };
      // attach search function to databuilder
      $oTable->setSearchFunction($wherefn);
      // return data for table
      return $oTable->output();
  }
}
