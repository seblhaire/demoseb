<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Carbon\Carbon;
use Seblhaire\DateRangePickerHelper\Facades\DateRangePickerHelper;
use Seblhaire\MenuAndTabUtils\Facades\MenuUtils;

class DaterangepickerController extends Controller
{

  /**
   * Demo page for DateRangePickerHelper
   * @param  string $type calendar type
   * @param  string $lang calendar language
   * @return View
   */
  public function index($type = 'simple', $lang = 'en'){
    // sets application language, here calendar language
    \App::setLocale($lang);
    $title = "DateRangePickerHelper";
    $cal = null;
    $cal2 = null;
    $initsingle = null;
    $initstart = null;
    $initend = null;
    // function content to display date returned by single calendar
    $applysimple = "$('#datesingle').val(picker.startDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdate') . "'));";
    // function content to display date returned by single calendar with time
    $applysimpletime = "$('#datesingle').val(picker.startDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdatetime') . "'));";
    // function content to display date returned by double calendar
    $applydouble = "$('#datestart').val(picker.startDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdate')
      . "'));\n$('#dateend').val(picker.endDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdate') . "'));";
    // function content to display date returned by double calendar with time
    $applydoubletime = "$('#datestart').val(picker.startDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdatetime')
        . "'));\n$('#dateend').val(picker.endDate.toFormat('" . config('daterangepickerhelper.default.luxoninputdatetime') . "'));";
    switch($type){
      case 'simple' :// single calendar
          $today = new Carbon;
          $calId = 'numCal';
          $initsingle = $today->format(config('daterangepickerhelper.default.carboninputdate')); // init date for input where result is displayed
          $cal = DateRangePickerHelper::init($calId, $today, $today, null, null, [
            'singleDatePicker' => true,
            'drops' => 'down', // calendat opens below
            'formlabel' => 'Date:',
            'usehiddeninputs' => false, // no hidden inputs
            'apply.daterangepicker' => $applysimple // cf above
          ]);
          break;
      case 'simpletime' : // single calendar with time
          $today = new Carbon;
          $calId = 'numCal2';
          $formatsimple = config('daterangepickerhelper.default.momentinputdatetime');
          $initsingle = $today->format(config('daterangepickerhelper.default.carboninputdatetime'));
          if ($lang = 'en'){
            $time = ['timePicker' => true];
          } else {
            $time = ['timePicker24Hour' => true];
          }
          $cal = DateRangePickerHelper::init($calId, $today, $today, null, null, array_merge([
            'singleDatePicker' => true,
            'drops' => 'down',
            'formlabel' => 'Date:',
            'usehiddeninputs' => false,
            'apply.daterangepicker' => $applysimpletime
          ], $time));
          break;
      case 'double' : // double calendar
          $start = new Carbon('6 days ago');
          $end = new Carbon;
          $max = $end;
          $min = null;
          $calId = 'logCal';
          $initstart = $start->format(config('daterangepickerhelper.default.carboninputdate'));;
          $initend = $end->format(config('daterangepickerhelper.default.carboninputdate'));;
          $cal2 = DateRangePickerHelper::init($calId, $start, $end, $min, $max, [
            'formlabel' => 'Dates:',
            'drops' => 'down',
            'usehiddeninputs' => false,
            'apply.daterangepicker' => $applydouble
          ]);
          break;
      case 'doubletime' : // double calendar with time + second
          $start = new Carbon('6 days ago');
          $end = new Carbon;
          $max = $end;
          $min = null;
          $calId = 'logCal2';
          $initstart = $start->format(config('daterangepickerhelper.default.carboninputdatetime'));;
          $initend = $end->format(config('daterangepickerhelper.default.carboninputdatetime'));
          if ($lang = 'en'){
            $time = ['timePicker' => true];
          } else {
            $time = ['timePicker24Hour' => true];
          }
          $cal2 = DateRangePickerHelper::init($calId, $start, $end, $min, $max, array_merge([
            'formlabel' => 'Dates:',
            'drops' => 'down',
            'usehiddeninputs' => false,
            'apply.daterangepicker' => $applydoubletime
          ], $time));
          break;
      case 'twocals' : // two calendars on same page
          $start = new Carbon('6 days ago');
          $end = new Carbon;
          $max = $end;
          $min = null;
          $calId = 'logCal';
          $cal = DateRangePickerHelper::init($calId, $end, $end, $min, $max, [
            'singleDatePicker' => true,
            'drops' => 'down',
            'formlabel' => 'Date:',
            'usehiddeninputs' => false,
            'apply.daterangepicker' => $applysimple
          ]);
          $calId = 'numCal2';
          if ($lang = 'en'){
            $time = ['timePicker' => true];
          } else {
            $time = ['timePicker24Hour' => true];
          }
          $cal2 = DateRangePickerHelper::init($calId, $start, $end, null, null, array_merge([
            'drops' => 'down',
            'formlabel' => 'Dates:',
            'usehiddeninputs' => false,
            'apply.daterangepicker' => $applydoubletime
          ], $time));
          $initsingle = $end->format(config('daterangepickerhelper.default.carboninputdate'));
          $initstart = $start->format(config('daterangepickerhelper.default.carboninputdatetime'));;
          $initend = $end->format(config('daterangepickerhelper.default.carboninputdatetime'));;
          break;
      case 'hidden' : // calendar standard use
          $start = new Carbon('6 days ago');
          $end = new Carbon;
          $max = $end;
          $min = null;
          $calId = 'logCal';
          $cal = DateRangePickerHelper::init($calId, $end, $end, $min, $max, [
            'singleDatePicker' => true,
            'drops' => 'down',
            'formlabel' => 'Date:',
            'usehiddeninputs' => true,
            'apply.daterangepicker' => "displayhiddeninputs();"
          ]);
          $start = new Carbon('2 month ago');
          $end = new Carbon;
          $calId = 'numCal2';
          if ($lang = 'en'){
            $time = ['timePicker' => true];
          } else {
            $time = ['timePicker24Hour' => true];
          }
          $cal2 = DateRangePickerHelper::init($calId, $start, $end, null, null, array_merge([
            'drops' => 'down',
            'formlabel' => 'Dates:',
            "timePickerSeconds" => true,
            'usehiddeninputs' => true,
            'apply.daterangepicker' => "displayhiddeninputs();"
          ], $time));
          break;
        default :
          return redirect()->route('daterangepicker', ['type' => 'simple']);
    }
    $sidemenu = MenuUtils::init('daterangepicker-menu', [ //see MenuUtilsController for details
      'ulclass' => 'nav flex-column sidemenu',
      'menu' => [
        'simple' => [
            'title' => 'Single date',
            'target' => route('daterangepicker')
          ],
          'simpletime' => [
              'title' => 'Single date + time',
              'target' => route('daterangepicker', ['type' => 'simpletime'])
          ],
          'double' => [
              'title' => 'Date range',
              'target' => route('daterangepicker', ['type' => 'double'])
          ],
          'doubletime' => [
              'title' => 'Date range + time',
              'target' => route('daterangepicker', ['type' => 'doubletime'])
          ],
          'twocals' => [
              'title' => 'Two calendars on same page',
              'target' => route('daterangepicker', ['type' => 'twocals'])
          ],
          'hidden' => [
              'title' => 'Hidden inputs',
              'target' => route('daterangepicker', ['type' => 'hidden'])
          ]
        ]
    ]);
    return view('daterangepicker', [
        'title' => $title,
        'languages' => [
            'en' => 'English',
            'fr' => 'Français',
        ],
        'currentlang' => $lang,
        'currenttype' => $type,
        'mainmenu' => $this->mainmenu->setCurrent('packages-topmenu'),
        'rightmenu' => $this->rightmenu,
        'cal' => $cal,
        'cal2' => $cal2,
        'initsingle' => $initsingle,
        'initstart' => $initstart,
        'initend' => $initend,
        'type' => $type,
        'sidemenu' => $sidemenu->setCurrent($type)
    ]);
  }
}
