<script type="text/javascript">
    $(document).on("click", ".cancelJOR", function () {
         var jor_id = $(this).data('id');
         $(".modal #jor_id").val(jor_id);
    });

    function completeJOR(baseurl,jor_id){
    var redirect = baseurl+"jor/completed_jor";
    var conf = confirm('Are you sure you want to tag this as Completed JOR?');
    if(conf){
        $.ajax({
            data: "jor_id="+jor_id,
            type: "POST",
            url: redirect,
            success: function(output){
                alert('Successfully tag as Completed JOR.');
                window.location=baseurl+'jor/jor_list/';
            }
        });
    }
}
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
</style>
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
                                    <li><span class="bread-blod">JOR List</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="import_pr" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Import Excel JOR
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </h5>                            
                </div>
                <form method='POST' action='upload_excel_jor' enctype="multipart/form-data" target='_blank'>
                    <div class="modal-body">
                        <div class="form-group">
                            Browse your computer:
                            <input type="file" name="excelfile_jor" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary btn-block" value='Proceed'>
                        <!-- <a href="<?php echo base_url(); ?>jor/jor_request"  class="btn btn-primary ">Proceed</a> -->
                    </div>
                </form>
            </div>
        </div>
    </div> 
    <div id="cancelJOR" class="modal modal-adminpro-general default-popup-PrimaryModal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header header-color-modal bg-color-1">
                    <h4 class="modal-title">Cancel JOR</h4>
                    <div class="modal-close-area modal-close-df">
                        <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                    </div>
                </div>
                <form method="POST" action = "<?php echo base_url();?>jor/cancel_jor">
                    <div class="modal-body-lowpad">
                        <div class="form-group">
                            <p class="m-b-0">Reason for Cancelling PR:</p>
                            <textarea name="reason" class="form-control"></textarea>
                        </div>
                        <center>       
                            <input type='hidden' name='jor_id' id = "jor_id">                 
                            <input type = "submit" class="btn btn-custon-three btn-primary btn-block" value = "Save">
                        </center>
                    </div>
                </form>
            </div>
        </div>
    </div> 
    <div class="admin-dashone-data-table-area">
        <div class="container-fluid">
             <form name="myform" action="<?php echo base_url(); ?>" method="post">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline8-list shadow-reset">
                            <div class="sparkline8-hd p-b-0" >
                                <div class="main-sparkline8-hd">
                                    <h1>JOR List</h1>
                                    <small>JOB ORDER REQUEST</small> 
                                    <div class="sparkline8-outline-icon">
                                        <a type='button' class="btn btn-custon-three btn-primary"  data-toggle="modal" data-target="#import_pr"> 
                                            <span class="fa fa-plus p-l-0"></span> Add JOR
                                        </a>
                                        <a href="<?php echo base_url(); ?>jor/jo_pending_forrfq" class="btn btn-custon-three btn-warning"><span class="p-l-0 fa fa-clock-o"></span> Pending for RFQ</a>
                                        <a href="<?php echo base_url(); ?>jor/completed_jor_list" class="btn btn-custon-three btn-success"><span class="p-l-0 fa fa-check"></span> Completed PR</a>
                                        <a href="<?php echo base_url(); ?>jor/cancelled_jor" class="btn btn-custon-three btn-danger"><span class="p-l-0 fa fa-ban"></span> Cancelled JOR</a>
                                    </div>
                                </div>
                            </div>                       
                            <div class="sparkline8-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" data-toggle="table" data-url="<?php echo base_url() ?>jor/jor_list_data" data-side-pagination="server" data-pagination="true" data-search="true" data-page-size="20" data-page-list="[20,50,100]" data-click-to-select="true" data-pagination-v-align="both" data-toolbar="#toolbar">
                                        <thead>
                                            <tr>
                                                <th data-field="jo_no" data-width="25%">JO NO</th>
                                                <th data-field="date_prepared" data-width="12.5%">Date Prepared</th>
                                                <th data-field="date_imported" data-width="13.1%">Date Upload</th>
                                                <th data-field="department" data-width="16.2%">Department</th>
                                                <th data-field="urgency">Urgency Number</th>
                                                <th data-field="jo_request">JO Request</th>
                                                <th data-field="jor_id" data-formatter="actionFormatter">
                                                    <center><span class="fa fa-bars"></span></center></th>
                                               
                                            </tr>
                                        </thead>
                                        <!-- <tbody>     
                                            <?php
                                                //if(!empty($jo_head)){ 
                                                foreach($jo_head AS $jh){ 
                                                    /*if($jh->jo_no=''){
                                                        $jor_no = $jh->jo_no;
                                                    }else if($jh->user_jo_no!=''){
                                                        $cenpri_no=$jh->user_jo_no;
                                                    }*/
                                            ?>                                
                                            <tr>
                                                <td><?php echo $jh->jo_no."-".COMPANY ." / ".$jh->user_jo_no;?></td>
                                                <td><?php echo $jh->date_prepared;?></td>
                                                <td><?php echo date("F d, Y",strtotime($jh->date_imported));?></td>
                                                <td><?php echo $jh->department;?></td>
                                                <td><center><?php echo $jh->urgency;?></center></td>
                                                <td><?php echo $jh->jo_request;?></td>
                                                <td>
                                                    <center>
                                                        <a href="<?php echo base_url(); ?>jor/jor_request/<?php echo $jh->jor_id?>" class="btn btn-custon-three btn-warning btn-xs">
                                                        <span class="fa fa-eye"></span>
                                                        </a>
                                                        <a href='#' onclick="completeJOR('<?php echo base_url(); ?>','<?php echo $jh->jor_id; ?>')" class="completePR btn btn-custon-three btn-success btn-xs" onclick="return confirm('Are you sure you want to complete this JOR?')" data-toggle="tooltip" data-placement="bottom" title="Complete" ><span class="fa fa-check" title="Complete"></span></a>
                                                        <a class="cancelJOR btn btn-custon-three btn-danger btn-xs" data-toggle="modal" data-target="#cancelJOR" data-id="<?php echo $jh->jor_id; ?>"><span class="fa fa-ban" title="Cancel"></span></a>
                                                    </center>
                                                </td>
                                            </tr>   
                                            <?php } ?>             
                                        </tbody> -->
                                    </table>
                                </div>                           
                            </div>
                        </div>
                    </div>
                </div>
            </form>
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

    function actionFormatter(value, row, index) {
        var id = esc(row.jor_id);

        return '<center>'
            + '<a href="' + baseUrl + 'jor/jor_request/' + id + '" title="View" class="btn btn-custon-three btn-warning btn-xs">'
            +     '<span class="fa fa-eye"></span>'
            + '</a> '
            + '<a href="#" onclick="completeJOR(\'' + baseUrl + '\',\''+ id + '\')" class="completePR btn btn-custon-three btn-success btn-xs" onclick="return confirm(\'Are you sure you want to complete this JOR?\')" data-toggle="tooltip" data-placement="bottom" title="Complete">'
            + '<span class="fa fa-check" title="Complete"></span>'
            + '</a> '
            + '<a class="cancelJOR btn btn-custon-three btn-danger btn-xs" title="Cancel" data-toggle="modal" data-target="#cancelJOR" data-id="' + id +'">'
            +     '<span class="fa fa-ban"></span>'
            + '</a>'
            + '</center>';
    }
</script>