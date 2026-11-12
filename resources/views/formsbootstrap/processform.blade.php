var processform = function(data){
  oldres = $('#result').val() + ($('#result').val() != '' ? "\n\n" : "");
  $('#result').val(oldres + data.formcontent);
  return data.message;
};