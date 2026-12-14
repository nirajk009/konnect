<style id="myStyles">
      
.assistant>rect {
    fill: #ffffff;
}

.assistant [control-node-menu-id]>circle {
    fill: #aeaeae;
}

.it-team>rect {
    fill: #b4ffff;
}

.it-team>text {
    fill: #039BE5;
}

.it-team>[control-node-menu-id] line {
    stroke: #039BE5;
}

.it-team>g>.ripple {
    fill: #00efef;
}

.hr-team>rect {
    fill: #fff5d8;
}

.hr-team>text {
    fill: #ecaf00;
}

.hr-team>[control-node-menu-id] line {
    stroke: #ecaf00;
}

.hr-team>g>.ripple {
    fill: #ecaf00;
}

.sales-team>rect {
    fill: #ffeedd;
}

.sales-team>text {
    fill: #F57C00;
}

.sales-team>[control-node-menu-id] line {
    stroke: #F57C00;
}

.sales-team>g>.ripple {
    fill: #F57C00;
}
image {
    /* float: right; */
    /* margin-left: 13px; */
   /* width: 50px;
    height: 50px;*/
}
tspan {
    /*float: left;*/
    font-size: 10px;
}
.boc-edit-form-instruments {
    display: none;
}
    </style>
<script type="text/javascript" src="<?php echo $this->config->item('asset_js'); ?>OrgChart.js"></script>
<?php
/*
  @Description: Admin list
  @Author: Samkit Kanadia
  @Date: 24-11-2016
 */

if (!defined('BASEPATH'))
    exit('No direct script access allowed');
?>
<?php
$viewname = $this->router->uri->segments[2];
$path_comman = $this->config->item('admin_base_url') . $viewname . '/payment_history/'.$this->uri->segment(4);
$admin_session = $this->session->userdata($this->lang->line('admin_session'));
?>
<?php
$org_image_name = "table-dis-icn.png";
if (isset($sortby) && $sortby == 'asc') {
    $sorttypepass = 'desc';
    $sort_image_name = "table-dis-up-icn.png";
} else {
    $sorttypepass = 'asc';
    $sort_image_name = "table-dis-down-icn.png";
}
$icon_path = $this->config->item("asset_images");
$user_image = !empty($parent_user[0]['profile_photo'])?$parent_user[0]['profile_photo']:'';
 $user_img_path = $this->config->item('user_pic_thumb_path').$user_image;
            $user_img_url = $this->config->item('user_pic_thumb_url').$user_image;
            $status='';
if($parent_user[0]['status'] == '1')
{
    $status = 'A';
}
else if($parent_user[0]['status'] == '2')
{
    $status = 'NU';
}
else
{
    $status = 'IA';
}            
?>
<div id="tree"></div>
<script>
    

window.onload = function () {
    OrgChart.templates.ana.plus = '<circle cx="15" cy="15" r="15" fill="#ffffff" stroke="#aeaeae" stroke-width="1"></circle>'
        + '<text text-anchor="middle" style="font-size: 18px;cursor:pointer;" fill="#757575" x="15" y="22">{collapsed-children-count}</text>';

    OrgChart.templates.invisibleGroup.padding = [20, 0, 0, 0];

    var chart = new OrgChart(document.getElementById("tree"), {
        template: "ana",
        enableDragDrop: false,
        assistantSeparation: 170,
        menu: {
            pdfPreview: {
                text: "Export to PDF",
                icon: OrgChart.icon.pdf(24, 24, '#7A7A7A'),
                onClick: preview
            },
            csv: { text: "Save as CSV" }
        },
        nodeMenu: {
            details: { text: "Details" },
            /*edit: { text: "Edit" },
            add: { text: "Add" },
            remove: { text: "Remove" }*/
        },
        align: OrgChart.ORIENTATION,
        toolbar: {
            fullScreen: true,
            zoom: true,
            fit: true,
            expandAll: true
        },
        nodeBinding: {
            field_0: "Name",
            field_1: "Email",
            field_2: "Designation",
            field_3: "TotalIncome",
            field_4: "WalletIncome",
            field_5: "PaidAmount",
            field_6: "OutstandingAmount",
            field_7: "PartnershipLevel",
            field_8: "JoinDate",
            field_9: "ExpiryDate",
            img_0: "img"
        },
        tags: {
            "top-management": {
                template: "invisibleGroup",
                subTreeConfig: {
                    orientation: OrgChart.orientation.bottom,
                    collapse: {
                        level: 1
                    }
                }
            },
            "it-team": {
                subTreeConfig: {
                    layout: OrgChart.mixed,
                    collapse: {
                        level: 1
                    }
                },
            },
            "hr-team": {
                subTreeConfig: {
                    layout: OrgChart.treeRightOffset,
                    collapse: {
                        level: 1
                    }
                },
            },
            "sales-team": {
                subTreeConfig: {
                    layout: OrgChart.treeLeftOffset,
                    collapse: {
                        level: 1
                    }
                },
            },
           /* "seo-menu": {
                nodeMenu: {
                    addSharholder: { text: "Add new sharholder", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addSharholder },
                    addDepartment: { text: "Add new department", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addDepartment },
                    addAssistant: { text: "Add new assitsant", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addAssistant },
                    edit: { text: "Edit" },
                    details: { text: "Details" },
                }
            },*/
            "menu-without-add": {
                nodeMenu: {
                    details: { text: "Details" },
                    edit: { text: "Edit" },
                    remove: { text: "Remove" }
                }
            },
            /*"department": {
                template: "group",
                nodeMenu: {
                    addManager: { text: "Add new manager", icon: OrgChart.icon.add(24, 24, "#7A7A7A"), onClick: addManager },
                    remove: { text: "Remove department" },
                    edit: { text: "Edit department" },
                    nodePdfPreview: { text: "Export department to PDF", icon: OrgChart.icon.pdf(24, 24, "#7A7A7A"), onClick: nodePdfPreview }
                }
            }*/
        }
    });

    chart.on("added", function (sender, id) {
        sender.editUI.show(id);
    });

    chart.on('drop', function (sender, draggedNodeId, droppedNodeId) {
        var draggedNode = sender.getNode(draggedNodeId);
        var droppedNode = sender.getNode(droppedNodeId);

        if (droppedNode.tags.indexOf("department") != -1 && draggedNode.tags.indexOf("department") == -1) {
            var draggedNodeData = sender.get(draggedNode.id);
            draggedNodeData.pid = null;
            draggedNodeData.stpid = droppedNode.id;
            sender.updateNode(draggedNodeData);
            return false;
        }
    });

    chart.editUI.on('field', function (sender, args) {
        var isDeprtment = sender.node.tags.indexOf("department") != -1;
        var deprtmentFileds = ["name"];

        if (isDeprtment && deprtmentFileds.indexOf(args.name) == -1) {
            return false;
        }
    });

    chart.on('exportstart', function (sender, args) {
        args.styles = document.getElementById('myStyles').outerHTML;
    });

    chart.load([
        { id: <?php echo $parent_user[0]["id"]; ?>, /*stpid: "hr-team",*/ Name: "<?php echo ucfirst($parent_user[0]["user_name"].'-'.$status); ?>", Email: "<?php echo $parent_user[0]["email"]; ?>", Designation: "<?=!empty($parent_user[0]["role_type"])?$parent_user[0]["role_type"]:''?>", TotalIncome: "<?=!empty($parent_user[0]["total_income"])?$parent_user[0]["total_income"]:''?>", WalletIncome: "<?=!empty($parent_user[0]["renewal_wallat_amount"])?$parent_user[0]["renewal_wallat_amount"]:''?>", PaidAmount: "<?=!empty($parent_user[0]["paid_amount"])?$parent_user[0]["paid_amount"]:''?>", OutstandingAmount: "<?=!empty($parent_user[0]["outstanding_amount"])?$parent_user[0]["outstanding_amount"]:''?>", PartnershipLevel: "<?=!empty($parent_user[0]["designation"])?$parent_user[0]["designation"]:''?>", JoinDate: "<?=!empty($parent_user[0]["join_date"])?$parent_user[0]["join_date"]:''?>", ExpiryDate: "<?=!empty($parent_user[0]["expire_date"])?$parent_user[0]["expire_date"]:''?>", img: "<?php if(!empty($parent_user[0]['profile_photo']) && (file_exists($user_img_path))) echo $user_img_url; else echo $this->config->item('asset_images').'small/user_image.png'; ?>" },
        <?php echo getNetworkTree($parent_user[0]["id"]); ?>
    ]);

    function preview() {
        OrgChart.pdfPrevUI.show(chart, {
            format: 'A4'
        });
    }

    function nodePdfPreview(nodeId) {
        OrgChart.pdfPrevUI.show(chart, {
            format: 'A4',
            nodeId: nodeId
        });
    }

    function addSharholder(nodeId) {
        chart.addNode({ id: OrgChart.randomId(), pid: nodeId, tags: ["menu-without-add"] });
    }

    function addAssistant(nodeId) {
        var node = chart.getNode(nodeId);
        var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["assistant"] };
        chart.addNode(data);
    }


    function addDepartment(nodeId) {
        var node = chart.getNode(nodeId);
        var data = { id: OrgChart.randomId(), pid: node.stParent.id, tags: ["department"] };
        chart.addNode(data);
    }

    function addManager(nodeId) {
        chart.addNode({ id: OrgChart.randomId(), stpid: nodeId });
    }
};
$('.edit-fields > hr').remove();
    </script>