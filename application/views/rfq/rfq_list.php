
   <script type="text/javascript">
 // $( document ).ready(function() {
 //    $("#createAOQ").attr("disabled", true);
 //    var $checkboxes = $('input[type="checkbox"]');
 //    $checkboxes.change(function(){
 //        var countCheckedCheckboxes = $checkboxes.filter(':checked').length;
 //        if(countCheckedCheckboxes  > 5){
 //           this.checked = false;
 //           alert('You can only choose up to 5 RFQs.');
 //        } 
 //         if(countCheckedCheckboxes  >= 1){
 //            $('#createAOQ').removeAttr("disabled");
 //         }
 //    });
 // });

$(document).ready(function () {
    $("#createAOQ").prop("disabled", true);
});

function updateAOQ() {
    var count = $('input.rfq_list:checked').length;
    $('#createAOQ').prop('disabled', count < 1);
}

$(document).on('change', 'input.rfq_list', function () {
    if ($('input.rfq_list:checked').length > 5) {
        this.checked = false;
        alert('You can only choose up to 5 RFQs.');
    }
    updateAOQ();
});

// after each page load, the new rows have no checks, so reset the button
$(document).on('post-body.bs.table', '#table', function () {
    updateAOQ();
});

$(document).on("click", "#addnotes_button", function () {
     var rfq_id = $(this).attr("data-id");
     $("#rfq_id1").val(rfq_id);

});
$(document).on("click", ".cancelRFQ", function () {
     var rfq_id = $(this).attr("data-id");
     $("#rfq_id").val(rfq_id);

});

</script>

<style>
    .fixed-table-loading { display: none !important; }
    .fixed-table-toolbar .search input {
        width: 310px;
        height: 38px;
        padding: 6px 16px;
        border: 1px solid #ccc;
        border-radius: 20px;
        box-shadow: none;
    }
    .fixed-table-toolbar .search input:focus {
        border-color: #4a90e2;
        box-shadow: 0 0 0 .2rem rgba(74,144,226,.25);
        outline: none;
    }
    .bootstrap-table .table > thead > tr > th .sortable,
    .bootstrap-table .table > thead > tr > th .sortable.both,
    .bootstrap-table .table > thead > tr > th .sortable.asc,
    .bootstrap-table .table > thead > tr > th .sortable.desc {
        background-image: none !important;
        padding-right: 8px !important;
    }
</style>


    <div id="cancelRFQ" class="modal modal-adminpro-general default-popup-PrimaryModal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header header-color-modal bg-color-1">
                    <h4 class="modal-title">Cancel RFQ</h4>
                    <div class="modal-close-area modal-close-df">
                        <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                    </div>
                </div>
                <form method="POST" action = "<?php echo base_url();?>rfq/cancel_rfq">
                    <div class="modal-body-lowpad">
                        <div class="form-group">
                            <p class="m-b-0">Reason for Cancelling RFQ:</p>
                            <textarea name="reason" class="form-control"></textarea>
                        </div>
                        <center>       
                            <input type = "hidden" id='rfq_id' name='rfq_id' >                 
                            <input type = "submit" class="btn btn-custon-three btn-primary btn-block" value = "Save">
                        </center>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="addnotes" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Notes
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </h5>                    
                </div>
                <form method='POST' action="<?php echo base_url(); ?>rfq/add_notes">
                    <div class="modal-body">
                        <textarea rows="5" class="form-control" placeholder="..." name = "notes"></textarea>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="rfq_id" id="rfq_id1">
                        <button type="submit" class="btn btn-primary btn-block">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>  
    <div class="breadcome-area mg-b-30 small-dn">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="breadcome-list map-mg-t-40-gl shadow-reset">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <div class="breadcome-heading">
                                    <form role="search" class="">
                                        <input type="text" placeholder="Search..." class="form-control">
                                        <a href=""><i class="fa fa-search"></i></a>
                                    </form>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                                <ul class="breadcome-menu">
                                    <li><a href="<?php echo base_url(); ?>">Home</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">RFQ List</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="admin-dashone-data-table-area">
        <div class="container-fluid">
         <form name="myform" action="<?php echo base_url(); ?>index.php/aoq/add_aoq" method="post">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline8-list shadow-reset">
                        <div class="sparkline8-hd p-b-0" >
                            <div class="main-sparkline8-hd">
                                <h1>RFQ List</h1>
                                <small>REQUEST FOR QUOTATION</small> 
                                <div class="sparkline8-outline-icon">
                                <input type='submit' id='createAOQ' class="btn btn-custon-three btn-primary" value='Create AOQ' >
                                <a href="<?php echo base_url(); ?>rfq/served_rfq" class="btn btn-custon-three btn-success" ><span class="fa fa-archive p-l-0"></span> Served RFQ</a> 
                                <a href="<?php echo base_url(); ?>rfq/cancelled_rfq" class="btn btn-custon-three btn-danger"><span class="p-l-0 fa fa-ban"></span> Cancelled RFQ</a>
                                </div>
                            </div>
                        </div>
                       
                        <div class="sparkline8-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">
                                <table class="table table-bordered table-hover" id="table"
                                       data-toggle="table"
                                       data-url="<?php echo base_url(); ?>rfq/rfq_list_data"
                                       data-side-pagination="server"
                                       data-pagination="true"
                                       data-page-size="100"
                                       data-page-list=""
                                       data-search="true"
                                       data-escape="false"
                                       data-pagination-v-align="both"
                                       data-sort-order="asc">
                                    <thead>
                                        <tr>
                                            <th data-field="rfq_id" data-sortable="false" data-width="5%" data-formatter="checkFormatter"><input type="checkbox" class="form-control" name="" onClick="toggle_multi(this)"></th>
                                            <th data-field="rfq_no" data-width="13%">RFQ #</th>
                                            <th data-field="pr_no" data-width="10%">PR #</th>
                                            <th data-field="vendor">Vendor</th>
                                            <th data-field="rfq_date" data-width="10%">RFQ Date</th>
                                            <th data-field="item" data-width="25%">Items</th>
                                            <th data-field="notes" data-sortable="false" data-width="10%">Notes</th> 
                                            <th data-field="rfq_id" data-sortable="false" data-width="15%" data-formatter="actionFormatter"><center><span class="fa fa-bars"></span></center></th>
                                        </tr>
                                    </thead>
                                     <!-- <tbody>
                                        <?php
                                        if(!empty($head)){
                                         foreach($head AS $h){ ?>
                                        
                                        <tr>
                                            <td>
                                                <?php if($h['completed']==1){ ?>
                                                 <input type="checkbox" class="form-control rfq_list" name="rfq[]" value="<?php echo $h['rfq_id']; ?>">
                                             <?php } ?>
                                            </td>
                                            <td><?php echo $h['rfq_no']; ?></td>
                                            <td><?php echo $h['pr_no']."-".COMPANY; ?></td>
                                            <td><?php echo $h['vendor']; ?></td>
                                           
                                            <td>
                                                <span style='text-align: left;'> <?php echo date('m.j.y', strtotime($h['rfq_date'])); ?></span>
                                            </td>
                                            <td style='font-size: 12px'>
                                                <?php foreach($items AS $it){ 
                                                    if($h['rfq_id']==$it['rfq_id']){
                                                        echo "- ". $it['item'] . "<br>";
                                                    } 
                                                 } ?>
                                            </td>
                                            <td><small><?php echo $h['notes']; ?></small></td>
                                            <td>
                                                <center>
                                                      <a href="<?php echo base_url(); ?>rfq/rfq_outgoing/<?php echo $h['rfq_id']; ?>" target='_blank' class="btn btn-custon-three btn-warning btn-xs" title="View RFQ Complete">
                                                        <span class="fa fa-eye"></span>
                                                    </a>
                                                    <a class="reviseRFQ btn btn-custon-three btn-secondary btn-xs" title="Add Notes" data-toggle="modal" data-target="#addnotes" id="addnotes_button" data-id="<?php echo $h['rfq_id']; ?>">
                                                        <span class="fa fa-plus"></span>
                                                    </a>
                                                  <?php if($h['completed']==0){ ?>
                                                     <a href="<?php echo base_url(); ?>rfq/complete_rfq/<?php echo $h['rfq_id']; ?>" class="cancelRFQ btn btn-custon-three btn-info btn-xs"  onclick="return confirm('Are you sure?')"><span class="fa fa-check" title="Canvass Complete"></span>
                                                    </a>
                                                <?php } ?>
                                                     <a class="duplicateRFQ btn btn-custon-three btn-info btn-xs" title="Duplicate" data-toggle="modal" data-target="#duplicateRFQ" data-id="">
                                                        <span class="fa fa-files-o"></span>
                                                    </a>                                               
                                                    <a class="cancelRFQ btn btn-custon-three btn-danger btn-xs cancelRFQ" data-toggle="modal" data-target="#cancelRFQ" data-id="<?php echo $h['rfq_id']; ?>"><span class="fa fa-ban" title="Cancel"></span>
                                                    </a>
                                                    <a href="<?php echo base_url(); ?>rfq/serve_rfq/<?php echo $h['rfq_id']; ?>" class="btn btn-custon-three btn-success btn-xs" onclick="return confirm('Are you sure this RFQ is already served?')" title="Served"><span class=" fa fa-archive"></span>
                                                    </a>
                                                </center>
                                            </td>
                                        </tr>  
                                        <?php }
                                        } ?>                                     
                                    </tbody>  -->
                                </table>

                            </div>
                           
                        </div>
                    </div>
                </div>
                 </form>
            </div>
        </div>
    </div>

    <!-- Data table area End-->

  <script>
  var baseUrl = "<?php echo base_url(); ?>";
  
  function esc(s) {
      return String(s == null ? '' : s)
          .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function checkFormatter(value, row, index) {
      var id = esc(row.rfq_id);

      if (row.completed == 1) {
        return '<input type="checkbox" class="form-control rfq_list" name="rfq[]" value="' + id + '">';
      } 
      return '';
  }

  function actionFormatter(value, row, index) {
      var id = esc(row.rfq_id);
      var html = '<center>'
          + '<a href="' + baseUrl + 'rfq/rfq_outgoing/' + id + '" target=\'_blank\' class="btn btn-custon-three btn-warning btn-xs" title="View RFQ Complete">'
          +     '<span class="fa fa-eye"></span>'
          + '</a> '
          + '<a class="reviseRFQ btn btn-custon-three btn-secondary btn-xs" title="Add Notes" data-toggle="modal" data-target="#addnotes" id="addnotes_button" data-id="' + id + '">'
          +     '<span class="fa fa-plus"></span>'
          + '</a> ';

        if (row.completed == 0) {
            html += '<a href="'+ baseUrl +'rfq/complete_rfq/' + id + '"class="cancelRFQ btn btn-custon-three btn-info btn-xs"  onclick="return confirm(\'Are you sure?\')">'
                + '<span class="fa fa-check" title="Canvass Complete"></span>'
                + '</a>';

        }

    html += '<a class="cancelRFQ btn btn-custon-three btn-danger btn-xs cancelRFQ" data-toggle="modal" data-target="#cancelRFQ" data-id="' + id + '">'
        + '<span class="fa fa-ban" title="Cancel"></span>'
        + '</a>'
        + '<a href="'+ baseUrl + 'rfq/serve_rfq/' + id + '" class="btn btn-custon-three btn-success btn-xs" onclick="return confirm(\'Are you sure this RFQ is already served?\')" title="Served">'
        + '<span class=" fa fa-archive"></span>'
        + '</a>'
        + '</center>';

    return html;
  }
  </script>