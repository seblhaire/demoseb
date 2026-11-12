import '../scss/app.scss'; // Important : importer le SCSS pour que Vite le compile
import $ from 'jquery';
window.$ = window.jQuery = $;
 // Import de Bootstrap JS (nécessaire pour les modales, dropdowns, tooltips, etc.)
import './bootstrap';
import * as bootstrap from 'bootstrap';
import { DateTime } from "luxon";
window.DateTime = DateTime;
import '@vendor/seblhaire/daterangepickerhelper/resources/js/sebdaterangepicker.js';
import '@vendor/seblhaire/tablebuilder/resources/js/tablebuilder.js';
import '@vendor/seblhaire/uploader/resources/js/upload.js';
import '@vendor/seblhaire/autocompleter/resources/js/autocompleter.js';
import '@vendor/seblhaire/tagsinput/resources/js/tagsinput.js';
import '@vendor/seblhaire/formsbootstrap/resources/js/seb.formsbootstrap.js';
import '@vendor/seblhaire/uploader/resources/js/upload.js';
import '@vendor/seblhaire/uploader/resources/js/uploadfunctions.js';
import '@node/jquery.scrollto/jquery.scrollTo.js';

