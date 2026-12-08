<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Seblhaire\BootstrapPaginator\Facades\BootstrapPaginator;
use Seblhaire\MenuAndTabUtils\Facades\MenuUtils;

//use Barryvdh\Debugbar\Facade as Debugbar;

class PaginatorController extends Controller
{

      /**
    * Demo page for BootstrapPaginator. Outputs a classical paginator (type classic), alphabetical (type alpha) or both paginators (type combi)
    * @param  string $paginatortype either classic|alpha|combi default classic
    * @param  string|integer $param1        route parameter: page number or initial letter : default null, equals 1 or 'all' depending on paginator type
    * @param  [type] $param2        second route parameter. default null, equals 1 for combi, not use in other cases
    * @return View                [description]
    */
    public function index($paginatortype = 'classic', $param1 = null, $param2 = null){

        $route = 'paginator'; //route to be used in paginators
        switch($paginatortype){
            case 'classic' :
                $max = 11;
                if (is_null($param1)) $param1 = 1; // default value
                if ($param1 > $max) return redirect()->route('paginator', ['paginatortype' => $paginatortype, 'param1' => 1]);
                $paginator2 = null; // only one paginator used
                $title = "Bootstrap Paginator (classical)";
                $title2 = 'Page ' . $param1;
                $options = [
                  'nbpages' => $max, //usually depends on data retrieved in database
                  'pageparam' => 'param1', // matches page parameter to actual route parameter. If your route uses config('bootstrappaginator.pageparam) ('page'), you dont need to set this value
                  'params' => [
                    'paginatortype' => 'classic' // additional parameter to be used to build route
                    ]
                  ];
                $paginator = BootstrapPaginator::init(
                  $param1, // page number
                  $route, // route name to be used in pagiantor items
                  $options
                );
                break;
            case 'alpha' :
                // sets default parameter
                $initial = is_null($param1) ?
                    config('bootstrappaginator.valueforall') : // this value is translation key paginator.all that you need to modify yourself
                      $param1;
                if (!preg_match('/^(all|[A-Z])$/', $initial)) return redirect()->route('paginator', ['paginatortype' => $paginatortype, 'param1' => 'all']);
                $paginator2 = null;
                $title = "Bootstrap Paginator (alpha)";
                $title2 = 'Page ' . $initial;
                $optionalpha = [
                  'type' => 'alpha', // sets paginator type
                  'initialparam' => 'param1', // parameter used by paginator. If you use  config('bootstrappaginator.initialparam) ('initial'), no need to use parameter
                  'params' => ['paginatortype' => 'alpha'] // additional parameter to build route
                ];
                $paginator = BootstrapPaginator::init($initial, $route, $optionalpha);
                break;
            case 'combi' :
                // this case combines both paginators in same page. See comments above
                $max = 4;
                $initial = is_null($param1) ? config('bootstrappaginator.valueforall') : $param1;
                if (!preg_match('/^(all|[A-Z])$/', $initial)) return redirect()->route('paginator', ['paginatortype' => $paginatortype, 'param1' => 'all']);
                $page = (is_null($param2) || !is_numeric($param2)) ? 1 : $param2;
                if ($param2 > $max) return redirect()->route('paginator', ['paginatortype' => $paginatortype, 'param1' => $initial, 'param2' => 1]);
                $optionalpha = ['type' => 'alpha', 'initialparam' => 'param1', 'params' => ['paginatortype' => 'combi']];
                $options = ['nbpages' => $max, 'pageparam' => 'param2', 'params' => ['paginatortype' => 'combi', 'param1' => $initial]];
                $paginator = BootstrapPaginator::init($page, $route, $options);
                $paginator2 = BootstrapPaginator::init($initial, $route, $optionalpha);
                $title = "Bootstrap Paginator (combi)";
                $title2 = 'Page ' . $initial . ' ' . $page;
                break;
            default:
                return redirect()->route('paginator', ['paginatortype' => 'classic', 'param1' => 1]);
        }
        $sidemenu = MenuUtils::init('paginator-menu', [
          'ulclass' => 'nav flex-column sidemenu',
          'menu' => [
            'classic-menu' => [
                'title' => 'Classical paginator',
                'target' => route('paginator')
              ],
            'alpha-menu' => [
              'target' => route('paginator', ['paginatortype' => 'alpha']),
              'title' => 'Alphabetic paginator'
            ],
            'combi-menu' => [
              'target' => route('paginator', ['paginatortype' => 'combi']),
              'title' => 'Combination'
            ]
          ]
        ]);
        // Simply send paginator(s) that you have inited before to your view
        return view('paginator', [
            'type' => $paginatortype,
            'title' => $title,
            'title2' => $title2,
            'paginator' => $paginator,
            'paginator2' => $paginator2,
            'mainmenu' => $this->mainmenu->setCurrent('packages-topmenu'),
            'rightmenu' => $this->rightmenu,
            'sidemenu' => $sidemenu->setCurrent($paginatortype . "-menu")
        ]);
    }
}
