var writeinarea = function(str){
      $('#result').val(
        ($('#result').val().length > 0 ? $('#result').val()   + "\n"  : '' )
        + str
      );
    }
    var output = function(label, varia){
      var out = '';
      if (Array.isArray(varia)){
        var content = '';
        for (var i = 0; i < varia.length; i++){
          var el = varia[i];
          if (content.length > 0){
            content += ',';
          }
          if (typeof el == 'string'){
            content += '"' + el + '"';
          }else{
            content += el;
          }
        }
        out += '[' + content +  ']';
      }else{
        out += varia;
      }
      writeinarea(label + ': ' + out);
    }

    var showlist = function(tag, data, object){
      writeinarea($('#result').val().length > 0 ? "\n\n"  : '');
      output('tag', data.taglabel);
      output(object.taglistid + ' count', object.count());
      output(object.taglistid + ' getArrayValues', object.getArrayValues());
      output(object.taglistid + ' getCommaSepValues', object.getCommaSepValues());
      output(object.taglistid + ' serialize', object.serialize('servals'));
    }
    