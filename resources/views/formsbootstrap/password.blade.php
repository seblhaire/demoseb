@extends('layout')

@section('title', $title)
@section('description', "Demo site of Laravel package FormsBootstrap, developped by Sébastien L'haire")
@section('content')
<div class="row">
  <div class="col-sm-3">
      {!! $sidemenu !!}
  </div>
    <div class="col-sm-9">
      <h3>{{ $title }}</h3>
      @include('formsbootstrap.lead')

<h3>Password input</h3>
<h4>Single input</h4>
<p>In this example we submit two inputs to our form:</p>
<ol>
  <li>first input is required; it is submitted to form and validated by Laravel validation rules;</li>
  <li>second input is required and is validated by your browser before it is sent to the script</li>
</ol>
<p>Example 1 could be used for a login form. Characters sent to form are obfuscated. In this case, your form validation does not need verify password validation rules.
But you need validate your password if your form is used to change the password. Example 2 verifies password before it is sent to form; it should not be used for a login
form.</p>
<p>Password validation rules are following:</p>
<ul>
  <li>Password must contain min. {{ config('formsbootstrap.defaults.password_common.min_password') }} characters and max. {{ config('formsbootstrap.defaults.password_common.max_password') }} characters;</li>
  <li>Password must contain a lower case character;</li>
  <li>Password must contain an upper case character;</li>
  <li>Password must contain a number;</li>
  <li>Password must contain a symbol, like {{ config('formsbootstrap.defaults.password_common.authorized_special_chars') }}.</li>
</ul>
<p>You can easily modify theses rules. For instance, a strong password should be at least 12 characters long. To change the validation regular expression,
  we recommend the use of a online regex editor which validates rules and explains the different segments, such as
  <a href="https://regex101.com/" target="_blank" rel="noopener noreferrer">regex101.com</a>.
</p>
<pre><code>
@{!! Form::bsPassword([
  'required' => true, // password is required
  'id' => 'pass1', // field id and name
  'validate' => false //no password rules check, e.g. if used to enter user pass for identification
]) !!}
@{!! Form::bsPassword([
  'labeltext' =>'Password with validation',
  'id' => 'pass2',
  'validate' => true // password is both required and validated
]) !!}
</code></pre>
{!! Form::bsOpen(['id' => 'form_password', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
@php
$pass1 = Form::bsPassword([
  'required' => true, // password is required
  'id' => 'pass1', // field id and name
  'validate' => false //no password rules check, e.g. if used to enter user pass for identification
]);
$pass2 = Form::bsPassword([
  'labeltext' =>'Password with validation',
  'id' => 'pass2',
  'validate' => true // password is both required and validated
]);
@endphp
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($pass1)) !!}<br/>
{!! nl2br(htmlspecialchars(Form::bsPassword(['labeltext' =>'Password with validation', 'id' => 'pass2', 'validate' => true]))) !!}
&lt;script type="text/javascript"&gt;<br/>
$(document).ready(function(){<br/>
    {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('pass1')))) !!}<br/>
    {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('pass2')))) !!}<br/>
});<br/>
&lt;/script&gt;
</code></p>
<br/><br/>
{!!  $pass1 !!}
{!!  $pass2 !!}
{!! Form::bsClose() !!}
<br/><br/>
<h4>Password with confirm</h4>
<p>In this example, a single function sets up a complete password change procedure.
  Old password check is optional; in the above example, password check is randomly
  true or false; therefore you may tray several time to validate form.
  You can also disable password generation
  and/or diplay password option.</p>
{!! Form::bsOpen(['id' => 'form_password2', 'action' => route('formsbootstrap_processform'), 'ajaxcallback' => 'processform']) !!}
@php
$pass = Form::bsPasswordWithConfirm([
  'checkoldpassurl' => route('formsbootstrap_checkoldpass'), // route used to verify old password
]);
@endphp
<pre><code>
@{!! Form::bsPasswordWithConfirm(['checkoldpassurl' => route('formsbootstrap_checkoldpass')]) !!}
</code></pre>
<p>Output:<br/><code>
{!! nl2br(htmlspecialchars($pass)) !!}
&lt;script type="text/javascript"&gt;<br/>
$(document).ready(function(){<br/>
    {!! str_replace('})', '<br/>})', str_replace('({', '({<br/>', str_replace(', ', ',<br/>', Form::printJsById('password')))) !!}<br/>
});<br/>
&lt;/script&gt;
</code></p>
<br/><br/>
{!! $pass !!}
{!! Form::bsClose() !!}
@include('formsbootstrap.result')

</div>
</div>
@endsection
@section('js')
@include('formsbootstrap.processform')
@endsection
@section('docreadyjs')
@include('formsbootstrap.emptyresults')
{!! Form::printJs() !!}
@endsection