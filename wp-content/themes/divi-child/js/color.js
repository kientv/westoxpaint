$(document).ready(function () {
// Lấy giá trị hash tag từ URL
var hash = window.location.hash.substring(1);

// Lấy element select box
var selectBox = document.getElementById("slGroupsColor");

// Tìm option tương ứng và đặt thuộc tính selected cho nó
for (var i = 0; i < selectBox.options.length; i++) {
    if (selectBox.options[i].value.indexOf(hash) !== -1) {
        selectBox.options[i].selected = true;
        // Lưu giá trị option được chọn vào localStorage
        localStorage.setItem("selectedOption", selectBox.options[i].value);
        break;
    }
}

// Thiết lập lại giá trị option được chọn khi trang được tải lại
var selectedOption = localStorage.getItem("selectedOption");
if (selectedOption) {
    for (var i = 0; i < selectBox.options.length; i++) {
        if (selectBox.options[i].value === selectedOption) {
            selectBox.options[i].selected = true;
            break;
        }
    }
}

LoadGroupsColor();

});
function LoadGroupsColor() {
    $.ajax({
        type: "GET",
        url: '/color/colors.json',
        success: function (respone) {
            var html = "";
	    var selectedOption = localStorage.getItem("selectedOption");
            for (var i = 0; i < respone.length; i++) {
                var item = respone[i];
                var file_name = item.file_name;
                var sName = item.Name;
                //if (i == 0) {
			//alert(file_name); alert(selectedOption);
		    if (file_name == selectedOption) {
                    	html += '<option value="' + file_name + '" selected>' + sName + '</option>';
		    } else {
			html += '<option value="' + file_name + '">' + sName + '</option>'
		    }
                    GetColors(file_name);
                //}
                //else {
                    //html += '<option value="' + file_name + '">' + sName + '</option>';
                //}
            }
            $('#slGroupsColor').empty().append(html);
        }
    });
}
function GetColors(file_name) {
    $.ajax({
        type: "GET",
        url: '/color/' + file_name,
        success: function (respone) {
            var html = "";
            var iCount = respone.length;
            for (var i = 0; i < iCount; i++) {
                var item = respone[i];
                var sName = item.COLOR_NAME;
                var sCode = item.COLOR_CODE;
                var sTenMaMau = item.COLOR_CODE_NAME;
                if (i == 0 || (i % 7) == 0) {
                    html += '<div class="cgBlock">';
                }
                html += "<div class='cgColour' style='background:" + sCode + "' onclick=\"cgView('" + sCode + "','" + sName + "','" + sTenMaMau + "','undefined','undefined')\" onmouseover=\"cgView('" + sCode + "','" + sName + "','" + sTenMaMau + "','undefined','undefined')\"><!-- --></div>";
                if ((i + 1) == iCount || ((i + 1) % 7) == 0) {
                    html += '</div>';
                }
            }
            $('#cgCont').empty().append(html);
        }
    });
}
$('#slGroupsColor').on('change', function (e) {
    var val = this.value;
    GetColors(val);
});
function cgView(color, name, id, name1, name2) {
    $("#nameColor").text(name);
    $("#codeColor").text(id);
    $("#colorPreview").css({ "background-color": color });
}
