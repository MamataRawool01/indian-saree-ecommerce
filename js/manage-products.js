let editRow = null;

document.getElementById("addBtn").onclick = function () {

    let name = document.getElementById("pName").value;
    let price = document.getElementById("pPrice").value;
    let desc = document.getElementById("pDesc").value;
    let imageInput = document.getElementById("pImage");

    if (name == "" || price == "" || desc == "") {
        alert("Please fill all fields");
        return;
    }

    if (editRow == null && imageInput.files.length == 0) {
        alert("Please select an image");
        return;
    }

    let imageSrc = "";

    if (imageInput.files.length > 0) {
        imageSrc = URL.createObjectURL(imageInput.files[0]);
    }

    if (editRow == null) {

        let table = document.getElementById("productTable");

        let row = table.insertRow(-1);

        row.innerHTML = `
        <td>${table.rows.length - 1}</td>
        <td>${name}</td>
        <td><img src="${imageSrc}" width="70" height="70"></td>
        <td>₹${price}</td>
        <td>${desc}</td>
        <td>
            <button class="edit">Edit</button>
            <button class="delete">Delete</button>
        </td>
        `;

        addEvents(row);

    } else {

        editRow.cells[1].innerText = name;
        editRow.cells[3].innerText = "₹" + price;
        editRow.cells[4].innerText = desc;

        if (imageInput.files.length > 0) {
            editRow.cells[2].innerHTML =
                `<img src="${imageSrc}" width="70" height="70">`;
        }

        editRow = null;
        document.getElementById("addBtn").innerText = "Add Product";
    }

    document.getElementById("productForm").reset();
};

function addEvents(row) {

    row.querySelector(".edit").onclick = function () {

        editRow = row;

        document.getElementById("pName").value = row.cells[1].innerText;
        document.getElementById("pPrice").value = row.cells[3].innerText.replace("₹", "");
        document.getElementById("pDesc").value = row.cells[4].innerText;

        document.getElementById("addBtn").innerText = "Update Product";
    };

    row.querySelector(".delete").onclick = function () {

        if (confirm("Delete this product?")) {
            row.remove();
        };

    };
}

document.querySelectorAll("#productTable tr").forEach(function (row, index) {
    if (index > 0) {
        addEvents(row);
    }
});