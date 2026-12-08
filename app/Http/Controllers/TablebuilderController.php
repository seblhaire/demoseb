<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;

use Seblhaire\TableBuilder\Facades\TableBuilderHelper;
use Seblhaire\TableBuilder\Requests\TableDataBuilderRequest;
use Seblhaire\MenuAndTabUtils\Facades\MenuUtils;

use App\Models\Tablecontent;
use App\Models\Log;
use App\Utils\Countries;

use Carbon\Carbon;
use Seblhaire\DateRangePickerHelper\Facades\DateRangePickerHelper;
use App\Http\Requests\TablebuilderGetRequest;
use App\Http\Requests\TablebuilderPostRequest;

class TablebuilderController extends Controller
{
  /**
   * Controller to display example tables in a page

   * @return View
   */
  public function index(TablebuilderGetRequest $request, $type = 'staticsimple')
  {
    //dd();
    $datepicker = null;
    $oTable2 = null;
    $validated = null;
    $req = '';
    if ($type == 'dynamic'){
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
    } else if ($type == 'double'){
      // Fist table: contains every column type. Retrieves data from a database contained in memory
      $oTable = TableBuilderHelper::initTable('tabtest', route("tableload"), array(
          'updateurl' => true,
          'itemsperpage' => 5,
          'pagechoices' => [
            5,
            10,
            15,
            20
          ],
          'customprintdatacard' => 'cardcontent', // js callback function to build card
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
      $oTable2 = TableBuilderHelper::initTable('tab2', route("tableload3"), array(
          'updateurl' => true,
          'itemsperpage' => 5,
          'pagechoices' => [
            5,
            10,
            15,
            20
          ],
          'buildfilters' => true,
          'paramsFunction' => 'doParams',
      ), $request);
      $oTable2->addColumn(TableBuilderHelper::initColumn('numeric', 'id', array(
          'title' => 'Id',
          'sortable' => true
      )));
      $oTable2->addColumn(TableBuilderHelper::initColumn('data', 'username', array(
          'title' => 'Username',
          'sortable' => true
      )));
      $oTable2->addColumn(TableBuilderHelper::initColumn('data', 'ip', array(
          'title' => 'IP',
          'sortable' => true
      )));
      $oTable2->addColumn(TableBuilderHelper::initColumn('date', 'date', array(
          'title' => 'Date',
          'sortable' => true,
          'defaultOrder' => 'asc'

      )));
      $validated = $request->validated();
      $start = isset($validated[config('tablebuilder.table.getattribute')]['tab2']['startdate']) ? 
                  Carbon::parse($validated[config('tablebuilder.table.getattribute')]['tab2']['startdate']) : Carbon::createFromDate(2025, 11, 25);
      $end = isset($validated[config('tablebuilder.table.getattribute')]['tab2']['enddate']) ? 
                  Carbon::parse($validated[config('tablebuilder.table.getattribute')]['tab2']['enddate']) :  Carbon::createFromDate(2026, 11, 24);
      $max = $end;
      $min = $start;
      $calId = 'tableCal';
      $datepicker = DateRangePickerHelper::init($calId, $start, $end, $min, $max, [
        'formlabel' => 'Dates:',
        'drops' => 'down',
         'apply.daterangepicker' => $oTable2->outputReload()
      ]);
      if (isset($validated[config('tablebuilder.table.getattribute')]) && count($validated[config('tablebuilder.table.getattribute')]) > 0){
        $req = config('tablebuilder.table.getattribute') . '=' . json_encode($validated[config('tablebuilder.table.getattribute')], JSON_PRETTY_PRINT);
      }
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
          'searchable' => false,
          'showcardmode' => false,
      ));
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'country', array(
          'title' => 'Country'
      )));
      $oTable->addColumn(TableBuilderHelper::initColumn('data', 'code', array(
          'title' => 'Code'
      )));
    } else{
      return redirect()->route('tablebuilder', ['type' => 'dynamic']);
    }
    $sidemenu = MenuUtils::init('table-menu', [
      'ulclass' => 'nav flex-column sidemenu',
      'menu' => [
        'staticsimple-menu' => [
          'title' => 'Static data simple table',
          'target' => route('tablebuilder', ['type' => 'staticsimple'])
        ],
        'static-menu' => [
          'title' => 'Static data table',
          'target' => route('tablebuilder', ['type' => 'static'])
        ],
        'dynamic-menu' => [
          'title' => 'Dynamic data table',
          'target' => route('tablebuilder', ['type' => 'dynamic'])
        ],
        'double-menu' => [
          'title' => 'Double tables',
          'target' => route('tablebuilder', ['type' => 'double'])
        ],
      ]
    ]);

    return view('tables.' . $type, array(
        'title' => 'Table builder',
        'type' => $type,
        'mainmenu' => $this->mainmenu->setCurrent('packages-topmenu'),
        'rightmenu' => $this->rightmenu,
        'oTable' => $oTable,
        'oTable2' => $oTable2,
        'sidemenu' => $sidemenu->setCurrent($type . "-menu"),
        'datepicker' => $datepicker,
        'req' => $req,
    ));
  }

  /**
   * builds table data for dynamic tables
   *
   * @param TableDataBuilderRequest $request
   *            request object sent to controller
   * @return Json object
   */
  public function loadTable(TableDataBuilderRequest $request)
  {
      $test = new Tablecontent(); // inits database
      $oTable = TableBuilderHelper::initDataBuilder($request); // init table data builder object
      $oTable->setQuery($test); // passes Eloquent table object to data Builder
                                // builds a search function for search field
      $wherefn = function (Builder $query) {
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
      $wherefn = function (array $data) {
          return (mb_stripos($data['code'], $this->searchTerm) !== false) || (mb_stripos($data['country'], $this->searchTerm) !== false);
      };
      // attach search function to databuilder
      $oTable->setSearchFunction($wherefn);
      // return data for table
      return $oTable->output();
  }

  public function loadTable3(TablebuilderPostRequest $request)
  {
      $log = new Log(); // inits database
      $oTable = TableBuilderHelper::initDataBuilder($request); // init table data builder object
      $oTable->setQuery($log); // passes Eloquent table object to data Builder
                                // builds a search function for search field
      $wherefn = function (Builder $query) use ($request){
          $query->where('date', '>=' , $request->input('startdate'))->where('date', '<=' , $request->input('enddate'))
          ->where(function (Builder $query){
              $query->where('username', 'like', '%' . $this->searchTerm . '%')
                ->orwhere('ip', 'like', '%' . $this->searchTerm . '%');
          }); 
      };
      // attach search function to databuilder
      $oTable->setSearchFunction($wherefn);
      // return data for table
      return $oTable->output();
  }
}