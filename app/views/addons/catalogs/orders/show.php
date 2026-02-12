<?php $page = 'details_of_order'; ?>
<?php require APPROOT . '/views/inc/header.php'; ?>
<?php require_once 'order_navigation.php'; ?>
    <div class="col-sm-6">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('overview'); ?></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <tr>
                    <th><?php echo label('no'); ?></th>
                    <td><?php echo $data['order']->corder_no; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('cost'); ?></th>
                    <td><?php echo user($data['order']->corder_added_by)->default_currency.number_format($data['order']->corder_cost, 2); ?></td>
                </tr>
                <tr>
                    <th><?php echo label('added_by'); ?></th>
                    <td><?php echo user($data['order']->corder_added_by)->username; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('date_added'); ?></th>
                    <td><?php echo dateTimeFormat($data['order']->corder_date_added); ?></td>
                </tr>
                <?php if($data['order']->corder_date_fulfilled){ ?>
                <tr>
                    <th><?php echo label('fulfilled_by'); ?></th>
                    <td><?php echo user($data['order']->corder_fulfilled_by)->username; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('date_fulfilled'); ?></th>
                    <td><?php echo dateTimeFormat($data['order']->corder_date_fulfilled); ?></td>
                </tr>
                <?php } ?>
                <?php if($data['order']->corder_date_cancelled){ ?>
                <tr>
                    <th><?php echo label('cancelled_by'); ?></th>
                    <td><?php echo user($data['order']->corder_cancelled_by)->username; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('date_cancelled'); ?></th>
                    <td><?php echo dateTimeFormat($data['order']->corder_date_cancelled); ?></td>
                </tr>
                <tr>
                    <th><?php echo label('cancel_reason'); ?></th>
                    <td><?php echo $data['order']->corder_cancel_reason; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    </div>
    <div class="col-sm-6">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('client_details'); ?></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <tr>
                    <th><?php echo label('firstname'); ?></th>
                    <td><?php echo $data['order']->firstname; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('lastname'); ?></th>
                    <td><?php echo $data['order']->lastname; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('phone'); ?></th>
                    <td><?php echo $data['order']->phone; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('email'); ?></th>
                    <td><?php echo $data['order']->email; ?></td>
                </tr>
                <tr>
                    <th><?php echo label('address'); ?></th>
                    <td><?php echo $data['order']->address; ?></td>
                </tr>
            </table>
        </div>
    </div>
    </div>
    <div class="col-sm-12">
    <div class="card mb-3">
        <div class="card-header"><?php echo label('items'); ?></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <tr>
                    <th><?php echo label('name'); ?></th>
                    <th><?php echo label('quantity'); ?></th>
                    <th><?php echo label('unit_cost'); ?></th>
                    <th><?php echo label('total_cost'); ?></th>
                </tr>
                <?php foreach(corder_items($data['order']->corder_id) as $item){ ?>
                <tr>
                    <td><?php echo $item->citem_name; ?></td>
                    <td><?php echo $item->corder_item_quantity; ?></td>
                    <td><?php echo currency_format($item->corder_item_cost); ?></td>
                    <td><?php echo bold_currency_format($item->corder_item_quantity*$item->corder_item_cost); ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
    </div>
<?php require APPROOT . '/views/inc/footer.php'; ?>