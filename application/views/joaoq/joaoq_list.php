   <script type="text/javascript">
    $(document).on("click", ".cancelAOQ", function () {
         var jor_aoq_id = $(this).data('id');
         $(".modal #jor_aoq_id").val(jor_aoq_id);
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
    /*.bootstrap-table .table > thead > tr > th .sortable,
    .bootstrap-table .table > thead > tr > th .sortable.both,
    .bootstrap-table .table > thead > tr > th .sortable.asc,
    .bootstrap-table .table > thead > tr > th .sortable.desc {
        background-image: none !important;
        padding-right: 8px !important;
    }*/
</style>
    <script src="<?php echo base_url(); ?>assets/js/aoq.js"></script> 
    <div id="cancelAOQ" class="modal modal-adminpro-general default-popup-PrimaryModal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header header-color-modal bg-color-1">
                    <h4 class="modal-title">Cancel AOQ</h4>
                    <div class="modal-close-area modal-close-df">
                        <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                    </div>
                </div>
                <form method="POST" action = "<?php echo base_url();?>joaoq/cancel_joaoq">
                    <div class="modal-body-lowpad">
                        <div class="form-group">
                            <p class="m-b-0">Reason for Cancelling AOQ:</p>
                            <textarea name="reason" class="form-control"></textarea>
                        </div>
                        <center>       
                            <input type = "hidden" id='jor_aoq_id' name='jor_aoq_id' >        
                            <input type = "submit" class="btn btn-custon-three btn-primary btn-block" value = "Save">
                        </center>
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
                                    <li><span class="bread-blod">JO AOQ List</span>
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
                        <div class="sparkline8-hd" style="padding-bottom: 0px">
                            <div class="main-sparkline8-hd" >
                                <h1>JO AOQ List</h1>
                                <small>JOB ORDER - ABSTRACT OF QUOTATION</small> 
                                <div class="sparkline8-outline-icon">
                                <a href="<?php echo base_url(); ?>joaoq/joaoq_served" class="btn btn-custon-three btn-success" ><span class="fa fa-archive p-l-0"></span> Served AOQ</a>
                                <a href="<?php echo base_url(); ?>joaoq/joaoq_cancelled" class="btn btn-custon-three btn-danger"><span class="p-l-0 fa fa-ban"></span> Cancelled AOQ</a>
                                  <!--   <a class="btn btn-custon-three btn-primary" href=">
                                        <span class="fa fa-plus p-l-0"></span>
                                        Create AOQ
                                    </a> -->
                                </div>
                            </div>
                        </div>
                       
                        <div class="sparkline8-graph">
                            <div class="datatable-dashv1-list custom-datatable-overright">
                                <table id="table" data-toggle="table" data-pagination="true" data-url="<?php echo base_url();?>joaoq/joaoq_list_data" 
                                    data-side-pagination="server"
                                       data-pagination="true"
                                       data-page-size="20"
                                       data-page-list="[20, 50, 100]"
                                       data-search="true"
                                       data-escape="false"
                                       data-pagination-v-align="both"
                                       data-sort-order="asc"
                                       data-toolbar="#toolbar"
                                       data-smart-display="false">
                                    <thead>
                                        <tr>
                                            <th data-field="date" data-width="6%">AOQ Date</th>
                                            <th data-field="jo_no" data-width="14%">JOR #</th>
                                            <th data-field="supplier" data-width="20%">Supplier</th>
                                            <th data-field="department" data-width="10%">Department</th>
                                            <th data-field="requestor" data-width="10%">Requestor</th>
                                            <th data-field="jor_aoq_id" data-width="7%" data-formatter="statusFormatter" data-sortable="false"><center>Status</center></th>
                                            <th data-field="jor_aoq_id" data-width="8%" data-formatter="actionFormatter" data-sortable="false"><center><span class="fa fa-bars"></span></center></th>
                                        </tr>
                                    </thead>
                                    <!-- <tbody>
                                        <?php foreach($heads AS $h){ ?>
                                        <tr>
                                            <td><?php echo date('F j, Y', strtotime($h['date'])); ?></td>
                                            <td><?php echo $h['jo_no']."-".COMPANY; ?></td>
                                            <td><?php echo $h['supplier']; ?></td>
                                            <td><?php echo $h['department']; ?></td>
                                            <td><?php echo $h['requestor']; ?></td>
                                            <?php if($h['refer_mnl']=='1') { ?>
                                            <td><span class='label label-primary'> Refer To Manila </span></td>
                                            <?php }else { ?>
                                            <td>
                                                <?php  
                                                    if($h['saved'] == '1' && $h['awarded'] =='0' ) { 
                                                        echo "<span class='label label-warning'> For TE </span>";
                                                    } else if($h['saved'] == '1' && $h['awarded'] =='1'){
                                                        echo "<span class='label label-success'>Awarded</span";
                                                    }else if($h['saved'] == '0' && $h['draft'] =='1'){
                                                        echo "<span class='label label-warning'>Draft</span";
                                                    }
                                                ?>
                                            </td>
                                            <?php } ?>
                                            <td>
                                                <center>
                                                     for three vendors 
                                                    <a href="<?php echo base_url(); ?>joaoq/joaoq_prnt/<?php echo $h['jor_aoq_id'];?>" target = "_blank" class="btn btn-custon-three btn-warning btn-xs" >
                                                        <span class="fa fa-eye"></span>
                                                    </a>
                                                    <?php if($h['refer_mnl']=='0' && $h['saved'] == '1' && $h['awarded'] =='0') { ?>
                                                    <a href="<?php echo base_url(); ?>joaoq/refer_mnl/<?php echo $h['jor_aoq_id'];?>" class="btn btn-custon-three btn-primary btn-xs"  onclick="return confirm('Are you sure?')" title="Refer To MNL">
                                                        <span class="fa fa-location-arrow"></span>
                                                    </a>
                                                    <?php } ?>

                                                    <a href="<?php echo base_url(); ?>joaoq/update_served/<?php echo $h['jor_aoq_id'];?>" class="btn btn-custon-three btn-success btn-xs"  onclick="return confirm('Are you sure?')" title="Served">
                                                        <span class="fa fa-archive"></span>
                                                    </a>

                                                    <a class="cancelAOQ btn btn-custon-three btn-danger btn-xs" data-toggle="modal" data-target="#cancelAOQ" data-id="<?php echo $h['jor_aoq_id']?>"><span class="fa fa-ban" title="Cancel"></span></a>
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

    function statusFormatter(value, row, index) {
        var id = esc(row.jor_aoq_id);
        
        if (row.refer_mnl == 1) {
          return '<center>'
          + '<span class=\'label label-primary\'> Refer To Manila </span>'
          + '</center>';
        } else {
            if (row.saved == 1 && row.awarded == 0) {
                return '<center><span class=\'label label-warning\'> For TE </span></center>'
            } else if (row.saved == 1 && row.awarded == 1) {
                return '<center><span class=\'label label-success\'>Awarded</span</center>'
            } else if (row.saved == 0 && row.draft == 1) {
                return '<center><span class=\'label label-warning\'>Draft</span></center>'
            }
        }
    }

    function actionFormatter(value, row, index) {
        var id = esc(row.jor_aoq_id);
          
        var html = '<center>'
            + '<a href="'+ baseUrl +'joaoq/joaoq_prnt/'+ id +'" target = "_blank" class="btn btn-custon-three btn-warning btn-xs" >'
            + '<span class="fa fa-eye"></span>'
            + '</a> ';
        
        if (row.refer_mnl == 0 && row.saved == 1 && row.awarded == 0) {
            html += '<a href="' + baseUrl + 'joaoq/refer_mnl/' + id + '" class="btn btn-custon-three btn-primary btn-xs"'
            + 'onclick="return confirm(\'Are you sure?\')" title="Refer To MNL"><span class="fa fa-location-arrow"></span>'
            + '</a> ';
        }

        html += '<a href="' + baseUrl + 'joaoq/update_served/'+ id +'" class="btn btn-custon-three btn-success btn-xs"'
        + 'onclick="return confirm(\'Are you sure?\')" title="Served"><span class="fa fa-archive"></span></a> '
        + '<a class="cancelAOQ btn btn-custon-three btn-danger btn-xs" data-toggle="modal" data-target="#cancelAOQ" data-id="'+ id +'"><span class="fa fa-ban" title="Cancel"></span></a>'
        + '</center>';

        return html;
    }
    </script>