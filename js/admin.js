
function alert_json(str) {
  alert(JSON.stringify(str));
  ajaxindicatorstop();
}


function ajaxindicatorstart(text) {
  if (jQuery('body').find('#resultLoading').attr('id') != 'resultLoading') {
    jQuery('body').append('<div id="resultLoading" style="display:none"><div><i class="flaticon-spinner-1 spin position-left"></i><div><h6>' + text + '</h6></div></div><div class="bg"></div></div>');
  }

  jQuery('#resultLoading').css({
    'width': '100%',
    'height': '100%',
    'position': 'fixed',
    'z-index': '10000000',
    'top': '0',
    'left': '0',
    'right': '0',
    'bottom': '0',
    'margin': 'auto'
  });

  jQuery('#resultLoading .bg').css({
    'background': '#000000',
    'opacity': '0.7',
    'width': '100%',
    'height': '100%',
    'position': 'absolute',
    'top': '0'
  });

  jQuery('#resultLoading>div:first').css({
    'width': '300px',
    'height': '75px',
    'text-align': 'center',
    'position': 'fixed',
    'top': '0',
    'left': '0',
    'right': '0',
    'bottom': '0',
    'margin': 'auto',
    'font-size': '16px',
    'z-index': '10',
    'color': '#ffffff'
  });

  jQuery('#resultLoading .bg').height('100%');
  jQuery('#resultLoading').fadeIn(300);
  jQuery('body').css('cursor', 'wait');
}

function ajaxindicatorstop() {
  jQuery('#resultLoading .bg').height('100%');
  jQuery('#resultLoading').fadeOut(300);
  jQuery('body').css('cursor', 'default');
}
jQuery(document).ajaxStart(function() {
  //show ajax indicator
  ajaxindicatorstart('Loading data.. please wait..');
}).ajaxStop(function() {
  //hide ajax indicator
  ajaxindicatorstop();
});

var data = new FormData();
$(document).on('change', '#file', function() {
  var names = [];
  for (var i = 0; i < $(this).get(0).files.length; ++i) {
    names.push($(this).get(0).files[i].name);
    var ext = $(this).get(0).files[i].name.split('.').pop().toLowerCase();
    if (jQuery.inArray(ext, ['gif', 'png', 'jpg', 'jpeg']) == -1) {
      msg_swal("Invalid Image File Format", "error");
    }
    // $("input[name=file]").val(names);
    var oFReader = new FileReader();
    oFReader.readAsDataURL($(this).get(0).files[0]);
    var f = ($(this).get(0).files[0]);
    var fsize = f.size || f.fileSize;
    if (fsize > 2000000) {
      msg_swal("Image File Size is very big!", "error");
    } else {
      //var files = $('input', '#customer_document_image').files[0];
      data.append("file", $(this).get(0).files[i]);
    }
  }
});
$(document).on('change', '#report', function() {
  var names = [];
  for (var i = 0; i < $(this).get(0).files.length; ++i) {
    names.push($(this).get(0).files[i].name);
    var ext = $(this).get(0).files[i].name.split('.').pop().toLowerCase();
    if (jQuery.inArray(ext, ['pdf']) == -1) {
      msg_swal("Invalid File Format,Only Pdf Format Support", "error");
    }
    // $("input[name=file]").val(names);
    var oFReader = new FileReader();
    oFReader.readAsDataURL($(this).get(0).files[0]);
    var f = ($(this).get(0).files[0]);
    var fsize = f.size || f.fileSize;
    if (fsize > 2000000) {
      msg_swal("File Size is very big!", "error");
    } else {
      //var files = $('input', '#customer_document_image').files[0];
      data.append("report", $(this).get(0).files[i]);
    }
  }
});


$("#form").submit(function(e) {
  e.preventDefault(); // avoid to execute the actual submit of the form.
  var action    = $("#action").val();
  var actionmsg = $("#actionmsg").val();  // getting msg
  ajaxindicatorstart(actionmsg);
  // Get form
  if ($('#form')[0].checkValidity() == false) {
    e.preventDefault();
    ajaxindicatorstop();
    return false;
  } else {
    var form_data = $('#form').serializeArray();
    $.each(form_data, function(key, input) {
      data.append(input.name, input.value);
    });
    //alert(data);
    //File data
    $.ajax({
      method: "POST",
      url: base_url + '/' + action,
      data: data, // serializes the form's elements.
      contentType: false,
      processData: false,
      cache: false,
      success: function(data) {
        var result = $.parseJSON(data);
        ajaxindicatorstop();
      
        if (result == 1) {
          success_swal("Login Successfully !", 'dashboard');
        } else if (result == 2) {
          msg_swal("Password is incorrect !", "error");
        } else if (result == 0) {
          msg_swal("Email Id is not found !", "error");
        } 
        else if (result == 3) 
        {
          msg_swal("Password and Confirm Password Should be Same !", "error");
        }     
        else {
          if (result.type == "success") {
            success_swal1(result.msg, 'success');
          }
        }
      },
      error: function(data) {
        //alert_json(data);
        ajaxindicatorstop();
      }
    });
  }
});

var data2 = new FormData();
$(".cat").click(function(e)
{
  e.preventDefault();
  ajaxindicatorstart('Please wait...');


  var action = $("#action_"+this.id).val();
  
  // Get form
  if ($('#popup_form_'+this.id)[0].checkValidity() == false) {
    e.preventDefault();
    ajaxindicatorstop();
    return false;
  } 
  else 
  {
    var form_data = $('#popup_form_'+this.id).serializeArray();
    $.each(form_data, function(key, input) {
      data2.append(input.name, input.value);
    });


    var url = base_url + '/'+ action ;
    $.ajax({
      method: "POST",
      url: url,
      data: data2, // serializes the form's elements.
      contentType: false,
      processData: false,
      cache: false,
      success: function(data) {
        var result = $.parseJSON(data);
        ajaxindicatorstop();
        if (result == 1) {
          success_swal("Login Successfully !", 'dashboard');
        } else if (result == 2) {
          msg_swal("Password is incorrect !", "error");
        } else if (result == 0) {
          msg_swal("Email Id is not found !", "error");
        } else {
          if (result.type == "success") {
            success_swal1(result.msg, 'success');
          }
        }
      },
      error: function(data) {
        alert_json(data);
      }
    });
    
  }
});






function success_swal(message, url) {
  swal({
    title: message,
    type: "success",
    showConfirmButton: false,
    timer: 1500
  }).
  then(function(result) {
    window.location = base_url + '/' + url;
    // location.reload();
  });
}

function success_swal1(message, url) {
  swal({
    title: message,
    type: "success",
    showConfirmButton: false,
    timer: 1500
  }).
  then(function(result) {
    //window.location = base_url +'/'+url;
    location.reload();
  });
}

function msg_swal(message, type) {
  swal({
    title: message,
    type: type,
    padding: '2em'
  });
  return true;
}

function row_delete(id, table_name, table_title, url, column) {
  swal({
    title: 'Are you sure to delete ' + table_title + ' ?',
    text: "You won't be able to revert this!",
    type: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Delete',
    padding: '2em'
  }).
  then(function(result) {
    if (result.value) {
      ajaxindicatorstart('Please wait...');
      $.ajax({
        method: "POST",
        url: base_url + '/admin/' + 'delete',
        data: {
          id: id,
          table_name: table_name,
          column: column
        },
        success: function(data) {
          ajaxindicatorstop();
          var result = $.parseJSON(data);
          if (result.type == "success") {
            msg_swal(result.msg, 'success');
            //location.reload();
          }
          location.reload();
        },
        error: function(data) {}
      });
    }
  });
}


$("body").on("click", "#sort", function () 
{  
   //ajaxindicatorstart('Please wait...');
   const data = $('#left-defaults > div > div > div > div >input').map(function() {
    return $(this).val()
  }).get();
  var table_name=$("#table_name").val(); 
 /* alert_json(data); */
   $.ajax({
                   type: "POST",
                   url:base_url+"/admin/sort",
                   async:false,
                   data:{data:data,table_name:table_name},
                   success:function(data)
                   {
                     //var result=$.parseJSON(data);
                     var result = $.parseJSON(data);
                     ajaxindicatorstop();
                      
                      if (result.type == "success") {
                        msg_swal(result.msg, 'success');
                        
                      }
                      location.reload();
                   },
                   error:function(data)
                   {
                    alert("error");
                   }
            });

});
var cnt=0;
// Multiple File Upload  IMage CODE From 
function vpb_image_preview(vpb_selector_) 
{
  var id = 1, last_id = last_cid = '';
  var row = $("input[name*='event_image_id']").length; 
  if(row>0)
  {
    cnt=row;
  }  
  $.each(vpb_selector_.files, function(vpb_o_, file)
  {
   

   if (file.name.length>0) 
   {
    if (!file.type.match('image.*')) 
    {
      return true;
    } // Do not add files which are not images
    else 
    {
    //Clear previous previewed files and start again
    //$('#vpb-display-preview').html('');
      var reader = new FileReader();
      reader.onload = function(e)
      {
          $('#vpb-display-preview').append(
          '<div class="col-md-3" id="col_'+cnt+'"><div id="selector_'+cnt+'" class="vpb_wrapper"> \
          <img style="width:100px;height:100px;" class="vpb_image_style" class="badge-collapsed-img" src="' + e.target.result + '" \
          title="'+ escape(file.name) +'" /><br /> \
          <a style="cursor:pointer;padding-top:5px;color:red;" title="Click here to remove '+ escape(file.name) +'" \
          onclick="vpb_remove_selected(\''+cnt+'\',\''+file.name+'\')">Remove</a> \
          </div></div>');
      }
      reader.readAsDataURL(file);

      var vpb_files = document.getElementById('vpb-data-file').files;
      //data.append("file", vpb_files);

      //data.delete("file[]");
      $.each(vpb_files, function(keys, values)
      {
        var im = values;
        var mf = values.size || values.fileSize;
        if (mf > 2000000) 
        {
        msg_swal("Image File Size is very big!", "error");
        } 
        else
        { 
         
        

         data.append("event_image[]", values);
         alert(JSON.stringify(values));
        }
      });
      
    }

  }
  else 
  {
  return false;
  }
 });
  cnt++;
}
function vpb_remove_selected(id,name)
{
  $('#col_'+id).remove();
  $('#v-add-'+id).remove();
  $('#selector_'+id).fadeOut();
}  