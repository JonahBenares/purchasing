<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/pr.js"></script>
    <script type="text/javascript">
        $(document).on("click", "#updateDP_button", function () {
            var pr_ids= $(this).attr("data-id");
            var group_id = $(this).attr("data-trigger");
            $("#pr_ids").val(pr_ids);
            $("#group_id").val(group_id);
        });

        $(document).on("click", "#updateRO_button", function () {
            var pr_idro= $(this).attr("data-id");
            var group_idro = $(this).attr("data-trigger");
            $("#pr_idro").val(pr_idro);
            $("#group_idro").val(group_idro);
        });

        $(document).on("click", "#RfqSend", function () {
            var pr_id= $(this).attr("data-id");
            var group = $(this).attr("data-group");
            $("#pr_id").val(pr_id);
            $("#group").val(group);
        });
        $(document).ready(function(){
            var supplier = document.getElementById("supplier").value;
            $("select.selectpicker").focus(function(){
                if(supplier==''){
                    $(this).next(".bootstrap-select").find('.selectpicker').focus();
                }
            });
        });
    </script>
    <style>
        .bootstrap-select button.dropdown-toggle:focus {
            outline: none !important;
        }
        .selectpicker:focus {
            border-color: #FAA0A0!important;
            box-shadow: 0 0 0 0.2rem #FAA0A0;
        } 
        select.selectpicker {
            display: block !important;
            float: left;
            overflow: hidden; 
            height: 34px;
            width: 0;
            border: 0; 
            padding: 0; 
            box-shadow: none; 
            color: white; 
        }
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
    }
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
                                    <li><a href="<?php echo base_url(); ?>index.php/pr/pr_list">PR List</a> <span class="bread-slash">/</span>
                                    </li>
                                    <li><span class="bread-blod">Pending for RFQ</span>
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
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline8-list shadow-reset">
                        <div class="sparkline8-hd p-b-0" >
                            <div class="main-sparkline8-hd">
                                <h1>Pending For RFQ</h1>
                                <small>PURCHASE REQUEST List</small> 
                                <div class="sparkline8-outline-icon">
                                </div>
                            </div>
                        </div>  
                        <div class="sparkline8-hd">
                            <div class="main-sparkline8-hd">                         
                                <!-- <form method="POST" action="<?php echo base_url(); ?>pr/create_rfq_group"> -->
                                    <table id="table" data-toggle="table" data-url="<?php echo base_url(); ?>pr/pending_forrfq_data" data-side-pagination="server" data-pagination="true" data-search="true" data-page-size="20" data-page-list="[20, 50, 100]"  data-pagination-v-align="both" data-smart-display="false">
                                        <thead>
                                            <th data-field="pr_no" class="text-center col-sm-4" data-halign="center" data-align="center" data-valign="middle"><b>PR No.</b></th>
                                            <th data-field="group" data-halign="center" data-align="left" data-valign="middle" data-sortable="false" data-formatter="detailsFormatter"></th>
                                        </thead>
                                        
                                        <!-- <?php if(!empty($head)){ foreach($head as $h){ ?>
                                            <tr>
                                                <td><span class="btn btn-block"><?php echo $h['pr_no']."-".COMPANY; ?></span></td>
                                                <td>
                                                    <table>                                                  
                                                        <tr>
                                                            <td width="15%"><a href="" ></a><h3 class="m-b-0"><b><?php echo 'Group ' . $h['group']; ?></b></h3></td>
                                                            <td width="30%"><?php echo $h['item']; ?></td>
                                                            <td width="30%"><?php echo $h['vendor']; ?></td>
                                                            <td width="15%"> 
                                                            <center>
                                                                <div class="btn-group">
                                                                    <?php if(empty($h['vendor'])){ ?>
                                                                        <a href="" onclick="choose_vendor('<?php echo base_url(); ?>', '<?php echo $h['group']; ?>','<?php echo $h['pr_id']; ?>')" class="btn btn-warning btn-sm " title="Choose Vendor">CV</a>                                                           
                                                                    <?php } else { ?>
                                                                         <input type='text' name='pr_id' value='<?php echo $h['pr_id']; ?>'>
                                                                        <input type='text' name='group' value='<?php echo $h['group']; ?>'> 
                                                                         <input type='submit' class="btn btn-primary btn-sm" value='RFQ' title="Create RFQ" onclick="return confirm('Are you sure you want to create RFQ?')"> 
                                                                        <a class="btn btn-primary btn-sm" id = "RfqSend" data-toggle="modal" data-target="#modalRfq" data-id = "<?php echo $h['pr_id']; ?>" data-group= "<?php echo $h['group']; ?>">RFQ</a>
                                                                    <?php } ?>     
                                                                    <a class="btn btn-info btn-sm" title="Direct Purchase" id="updateDP_button" data-id="<?php echo $h['pr_id']; ?>" data-trigger="<?php echo $h['group']; ?>" data-toggle="modal" data-target="#directpurch">DP</a>
                                                                    <a href=""  data-toggle="modal" id="updateRO_button" data-id="<?php echo $h['pr_id']; ?>" data-trigger="<?php echo $h['group']; ?>" data-target="#repord" class="btn btn-success btn-sm" title="Repeat Order">RO</a>
                                                                </div>
                                                            </center>
                                                            </td>
                                                        </tr>                                              
                                                    </table>
                                                </td>
                                            </tr> 
                                        <?php } } ?>                   -->
                                    </table>
                                <!-- </form> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Data table area End-->
    <div class="modal fade" id="modalRfq" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Confirmation
                        <!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button> -->
                    </h5>
                    
                </div>
                <form method="POST" action="<?php echo base_url(); ?>pr/create_rfq_group">
                    <div class="modal-body">
                        Are you sure you want to create RFQ?
                    </div> 
                    <input type='hidden' name='pr_id' id="pr_id">
                    <input type='hidden' name='group' id="group">
                    <div class="modal-footer">
                        <center>
                            <input type="submit" class="btn btn-danger" data-dismiss="modal" aria-label="Close" value="Cancel">
                            <input type="submit" name="submit" class="btn btn-primary" value="Ok">
                        <center>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="directpurch" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Direct Purchase
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </h5>
                    
                </div>
                <form method="POST" action = "<?php echo base_url();?>pr/redirect_pod">
                    <div class="modal-body">
                        Date:
                        <input type="date" name="po_date" value = "<?php echo date('Y-m-d'); ?>" style = "pointer-events: none;" class="form-control" >
                        <br>
                        Vendor:
                        <select class="form-control selectpicker" id="supplier" name = "vendor" data-show-subtext="true" data-live-search="true" required style="display:none">
                            <option value = ''>--Select Supplier--</option>
                            <?php foreach($supplier AS $sup){ ?>
                            <option value = "<?php echo $sup->vendor_id; ?>"><?php echo $sup->vendor_name; ?></option>
                            <?php } ?>
                        </select>
                    </div> 
                    <input type="hidden" name="pr_ids" id="pr_ids">
                    <input type="hidden" name="group_id" id="group_id">
                    <div class="modal-footer">
                        <input type="submit" name="submit" class="btn btn-primary btn-block" value="Save">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="repord" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Repeat Order
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </h5>                    
                </div>
                <form method="POST" action = "<?php echo base_url();?>pr/create_reorderpo">
                    <div class="modal-body">
                        Date:
                        <input type="date" name="po_date" value = "<?php echo date('Y-m-d'); ?>" style = "pointer-events: none;" class="form-control">
                        <br>
                        Vendor:
                        <select class="form-control selectpicker" name = "supplier" data-show-subtext="true" data-live-search="true">
                            <option value = ''>--Select Supplier--</option>
                            <?php foreach($supplier AS $sup){ ?>
                            <option value = "<?php echo $sup->vendor_id; ?>"><?php echo $sup->vendor_name; ?></option>
                            <?php } ?>
                        </select>
                         Notes:
                        <textarea class="form-control" name = "notes" rows="5"></textarea>
                        <br>
                    </div> 
                    <input type="hidden" name="pr_idro" id="pr_idro">
                    <input type="hidden" name="group_idro" id="group_idro">
                    <div class="modal-footer">
                        <input type="submit" name="submit" class="btn btn-primary btn-block" value="Save">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>

    var baseUrl = "<?php echo base_url(); ?>";

    function esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    function lines(s) {
    // the controller sends " - name<br> - name2<br>"; escape each line, keep the <br>
    return String(s == null ? '' : s)
        .split('<br>')
        .map(function (x) { return esc(x); })
        .join('<br>');
    }

    function detailsFormatter(value, row) {
        var g   = esc(row.group);
        var pid = esc(row.pr_id);

        var items   = lines(row.item);
        var vendors = lines(row.vendor);

        var btn;
        if (!row.vendor) {
            btn = '<a href="" onclick="choose_vendor(\'' + baseUrl + '\',\'' + g + '\',\'' + pid + '\')" class="btn btn-warning btn-sm" title="Choose Vendor">CV</a>';
        } else {
            btn = '<a class="btn btn-primary btn-sm rfq-send" data-toggle="modal" data-target="#modalRfq" data-id="' + pid + '" data-group="' + g + '">RFQ</a>';
        }
            btn += ' <a class="btn btn-info btn-sm dp-btn" title="Direct Purchase" data-id="' + pid + '" data-trigger="' + g + '" data-toggle="modal" data-target="#directpurch">DP</a>'
                 + ' <a class="btn btn-success btn-sm ro-btn" title="Repeat Order" data-id="' + pid + '" data-trigger="' + g + '" data-toggle="modal" data-target="#repord">RO</a>';

        return '<table width="100%"><tr>'
             + '<td width="15%"><h3 class="m-b-0 text-center"><b>Group ' + g + '</b></h3></td>'
             + '<td width="30%">' + items + '</td>'
             + '<td width="30%">' + vendors + '</td>'
             + '<td width="25%"><center><div class="btn-group">' + btn + '</div></center></td>'
             + '</tr></table>';
    }

    $(document).on("click", ".dp-btn", function () {
        $("#pr_ids").val($(this).attr("data-id"));
        $("#group_id").val($(this).attr("data-trigger"));
    });
    $(document).on("click", ".ro-btn", function () {
        $("#pr_idro").val($(this).attr("data-id"));
        $("#group_idro").val($(this).attr("data-trigger"));
    });
    $(document).on("click", ".rfq-send", function () {
        $("#pr_id").val($(this).attr("data-id"));
        $("#group").val($(this).attr("data-group"));
    });
    </script>