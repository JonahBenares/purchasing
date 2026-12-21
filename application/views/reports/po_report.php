    <?php $CI =& get_instance(); ?>
    <link href="<?php echo base_url(); ?>assets/css/select2.min.css" rel="stylesheet" />
    <script src="<?php echo base_url(); ?>assets/js/select2.min.js"></script>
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
        tr.fd td { background-color: #b9ffb9 !important; }   /* served / delivered */
        tr.cd td { background-color: #cacaca !important; }   /* cancelled */
        tr.pi td { background-color: #ffecd0 !important; }   /* PO issued */
        tr.green  td { background-color: #b9ffb9 !important; }
        tr.yellow td { background-color: #fff6b3 !important; }   /* replace with your old yellow */
        tr.peach  td { background-color: #ffecd0 !important; }
    </style>
    <div id="filter_pr" class="modal modal-adminpro-general default-popup-PrimaryModal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header header-color-modal bg-color-1">
                    <h4 class="modal-title"><span class="fa fa-filter"></span>Filter</h4>
                    <div class="modal-close-area modal-close-df">
                        <a class="close" data-dismiss="modal" href="#"><i class="fa fa-close"></i></a>
                    </div>
                </div>
                <form id="filterForm" method="POST" action="<?php echo base_url();?>reports/search_po/<?php echo $year;?>/<?php echo $month;?>">
                    <div class="modal-body-lowpad">                        
                        <div class="form-group">
                            <p class="m-b-0">PR No:</p>
                            <select name="pr_no" class="form-control selectpicker" data-live-search="true">
                                <option value = "">--Select PR Number--</option>
                                <?php foreach($pr_no1 AS $pr){ ?>
                                <option value = "<?php echo $pr->pr_id;?>"><?php echo $pr->pr_no."-".COMPANY; ?></option>
                                <?php } ?>
                            </select>
                        </div>   
                        <div class="form-group">
                            <p class="m-b-0">Date of PO:</p>
                            <input type="date" name="date_po" class="form-control">
                        </div>    
                        <div class="form-group">
                            <p class="m-b-0">PO No:</p>
                            <input type="text" name="po_no" class="form-control">
                        </div> 
                        <div class="form-group">
                            <p class="m-b-0">Purpose:</p>
                            <input type="text" name="purpose" class="form-control">
                        </div>   
                        <div class="form-group">
                            <p class="m-b-0">Enduse:</p>
                            <input type="text" name="enduse" class="form-control">
                        </div>   
                        <div class="form-group">
                            <p class="m-b-0">Requestor:</p>
                            <input name="requestor" class="form-control">
                            <!-- <select name="requestor" class="form-control">
                                <option value = "">--Select Requestor--</option>
                                <?php foreach($employees AS $emp){ ?>
                                <option value = "<?php echo $emp->employee_id;?>"><?php echo $emp->employee_name; ?></option>
                                <?php } ?>
                            </select> -->
                        </div>   
                        <div class="form-group">
                            <p class="m-b-0">Description:</p>
                            <input name="description" class="form-control">
                            <!-- <select name="description" class="form-control">
                                <option value = "">--Select Item--</option>
                                <?php foreach($items AS $i){ ?>
                                <option value = "<?php echo $i->item_id;?>"><?php echo $i->item_name." - ".$i->item_specs; ?></option>
                                <?php } ?>
                            </select> -->
                        </div>      
                        <div class="form-group">
                            <p class="m-b-0">Supplier:</p>
                            <select name="supplier" class="form-control selectpicker" data-live-search="true">
                                <option value = "">--Select Supplier--</option>
                                <?php foreach($vendors AS $s){ ?>
                                <option value = "<?php echo $s->vendor_id;?>"><?php echo $s->vendor_name; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <input type="hidden" name="month" value = "<?php echo $month; ?>">            
                        <input type="hidden" name="year" value = "<?php echo $year; ?>">                
                        <center>
                            <input type="submit" class="btn btn-custon-three btn-primary btn-block" value="Proceed">
                            <button type="button" id="resetFilters" class="btn btn-custon-three btn-default btn-block">Clear</button>
                        </center>
                    </div>
                </form>
            </div>
        </div>
    </div> 
    <div class="admin-dashone-data-table-area m-t-15 ">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="sparkline8-list shadow-reset">
                        <div class="sparkline8-hd p-b-0" >
                            <div class="main-sparkline8-hd">
                                <h1><button onclick="return quitBox('quit');" class=" btn btn-xs btn-success"><span class="fa fa-arrow-left"></span></button>
                                    PO Summary <b style="color:blue"><?php echo $date; ?></b>
                                </h1>
                                <small class="p-l-25">&nbsp;PURCHASE ORDER</small> 
                                <div class="sparkline8-outline-icon">
                                        <a id="exportLink" href="<?php echo base_url(); ?>reports/export_po/<?php echo $year; ?>/<?php echo $month; ?>" class="btn btn-custon-three btn-info"> 
                                            <span class="fa fa-upload"></span> Export to Excel
                                        </a>
                                    <a type='button' class="btn btn-custon-three btn-success"  data-toggle="modal" data-target="#filter_pr"> 
                                        <span class="fa fa-filter p-l-0"></span> Filter
                                    </a>
                                </div>
                            </div>
                        </div>   
                        <?php if(!empty($filt)){ ?>     
                        <span class='btn btn-success disabled'>Filter Applied</span><?php echo $filt ?>, <a href='<?php echo base_url(); ?>index.php/reports/po_report/<?php echo $year; ?>/<?php echo $month; ?>' class='remove_filter alert-link pull-right btn'><span class="fa fa-times"></span></a>                    
                        <?php } ?>      
                        <div class="sparkline8-graph" >
                            <div class="datatable-dashv1-list custom-datatable-overright" style="overflow-x: scroll;">
                                <table id="table" data-toggle="table" data-url="<?php echo base_url(); ?>reports/po_report_data/<?php echo $year; ?>/<?php echo $month; ?>" data-side-pagination="server" data-pagination="true" data-search="true" data-toolbar="#toolbar" data-row-style="rowStyle" 
                                    data-pagination-v-align="both" data-smart-display="false" data-page-size="20" data-page-list="20,50,100" data-escape="false"
                                    data-query-params="queryParams">
                                    <thead>
                                        <tr>
                                            <th data-field="pr_no">PR No.</th>
                                            <th data-field="purpose">Purpose</th>
                                            <th data-field="enduse">Enduse</th>
                                            <th data-field="po_date">Date Of PO</th>
                                            <th data-field="po_no">PO No.</th>
                                            <th data-field="requested_by">Requested By</th>
                                            <th data-field="po_qty">PO Qty</th>
                                            <th data-field="qty">Received Qty</th>
                                            <th data-field="uom">UOM</th>
                                            <th data-field="item">Item Description</th>
                                            <th data-field="status">Status</th>
                                            <th data-field="status_remarks">Status Remarks</th>
                                            <th data-field="supplier">Supplier </th>
                                            <th data-field="terms">Payment Term</th>
                                            <th data-field="unit_price">Unit Price</th>
                                            <th data-field="total">Total Price</th>
                                            <th data-field="remarks">Remarks</th>										
                                        </tr>
                                    </thead>
                                    <!-- <style type="text/css">
                                        tr.fd td{
                                            background-color: #b9ffb9;
                                        }

                                        tr.cd td{
                                            background-color: #cacaca;
                                        }

                                        tr.pi td{
                                            background-color: #ffecd0;
                                        }
                                    </style>
                                    <tbody>                               
                                        <tr>
                                            <?php 
                                            if(!empty($po)){
                                            foreach($po AS $p){ 
                                                /*foreach($po_items AS $items){*/
                                                    $total = $p['po_qty']*$p['unit_price'];
                                                    $jo_issue=$CI->like($p['status'], "PO Issued");
                                        ?>                                     
                                        <tr>
                                        <?php if($p['served']=='1' && $p['po_qty'] > $p['qty']){ 
                                            echo "class='pi'";
                                        } else if($p['served']=='1'){
                                            echo "class='fd'";
                                        }else if($p['cancelled']=='1') {
                                            echo "class='cd'";
                                        }else if($p['status']=='PO Issued') {
                                            echo "class='pi'";
                                        } ?>>
                                        <tr>
                                        <?php if($p['status']=='Fully Delivered'){
                                                echo "class='green'";
                                            } else if($p['status']=='Partially Delivered') {
                                                echo "class='yellow'";
                                            } else if($p['status']=='Cancelled') {
                                                echo "class='cd'";
                                            } else if($p['status']=='Partially Delivered / Cancelled') {
                                                echo "class='cd'";
                                            }else if($jo_issue=='1') {
                                                echo "class='peach'";
                                            }
                                        ?>>
                                            <td><?php echo $p['pr_no']."-".COMPANY;?></td>
                                            <td><?php echo $p['purpose'];?></td>
                                            <td><?php echo $p['enduse'];?></td>
                                            <td><?php echo $p['po_date'];?></td>
                                            <td><?php echo $p['po_no']."-".COMPANY;?></td>
                                            <td><?php echo $p['requested_by'];?></td>
                                            <td><?php echo $p['po_qty'];?></td>
                                            <td><?php echo $p['qty'];?></td>
                                            <td><?php echo $p['uom'];?></td>
                                            <td><?php echo $p['item'];?></td>
                                            <td><?php echo $p['status']; ?></td>
                                            <td><?php echo $p['status_remarks']; ?></td>
                                            <td><?php echo $p['supplier'];?></td>
                                            <td><?php echo $p['terms'];?></td>
                                            <td><?php echo $p['currency'] . " ".$p['unit_price'];?></td>
                                            <td><?php echo $p['currency'] . " ".number_format($total,2);?></td>
                                            <td><?php echo $p['notes'];?></td>
                                        </tr> 
                                        <?php } } ?>
                                        </tr>                    
                                    </tbody> -->
                                </table>
                            </div>                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        function goBack() {
            window.history.back();
        }

        $('.select2').select2();
    
    
    // <!-- Data table area End-->

        var baseUrl = "<?php echo base_url(); ?>";
        var year    = "<?php echo $year; ?>";
        var month   = "<?php echo $month; ?>";
        var filters = {};     // what the user picked in the Filter modal

        // 1) sent with every table request (page change, sort, search)
        function queryParams(params) {
            return $.extend(params, filters);
        }

        // 2) the Export link, built in the same segment order your export_po uses
        function exportUrl() {
            var url = baseUrl + 'reports/export_po/' + year + '/' + month;
            if ($.isEmptyObject(filters)) return url;
            var keys = ['pr_no','date_po','po_no','purpose','enduse','requestor','description','supplier'];
            $.each(keys, function (i, k) {
                url += '/' + (filters[k] ? encodeURIComponent(filters[k]) : 'null');
            });
            return url;
        }

        // 3) Proceed: store the filters, reload the table, update Export
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            filters = {};
            $.each($(this).serializeArray(), function (i, f) {
                if (f.value !== '' && f.name !== 'month' && f.name !== 'year') {
                    filters[f.name] = f.value;
                }
            });
            $('#exportLink').attr('href', exportUrl());
            $('#table').bootstrapTable('refresh', {pageNumber: 1});
            $('#filter_pr').modal('hide');
        });

        // 4) Clear
        $('#resetFilters').on('click', function () {
            filters = {};
            $('#filterForm')[0].reset();
            $('#filterForm .selectpicker').selectpicker('refresh');
            $('#exportLink').attr('href', exportUrl());
            $('#table').bootstrapTable('refresh', {pageNumber: 1});
            $('#filter_pr').modal('hide');
        });

        
       function rowStyle(row, index) {
            var qty    = parseFloat(row.qty)    || 0;
            var po_qty = parseFloat(row.po_qty) || 0;
            var status = String(row.status || '').trim().toLowerCase();
            var cls = '';

            // status-based (second block)
            if (status === 'fully delivered') {
                cls = 'green';
            } else if (status === 'partially delivered') {
                cls = 'yellow';
            } else if (status === 'cancelled' || status === 'partially delivered / cancelled') {
                cls = 'cd';
            } else if (status.indexOf('po issued') !== -1) {
                cls = 'peach';
            // flag-based (first block), used when no status matched
            } else if (row.served == '1' && po_qty > qty) {
                cls = 'pi';
            } else if (row.served == '1') {
                cls = 'fd';
            } else if (row.cancelled == '1') {
                cls = 'cd';
            }

            return { classes: cls };
        }
    </script>