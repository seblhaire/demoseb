<p>Insert following in blade template:</p>
<ul>
<li>where you need table output: <code>@{!! $uploader->printDiv() !!}</code></li>
<li>inside Js code in a <code>$(document).ready({ })</code> clause: <code>@{!! $uploader->printJsInit() !!}</code></li>
</ul>