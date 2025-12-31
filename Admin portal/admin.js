function updateStatus() {
alert("Order status updated!");
}


function addFood() {
let name = document.getElementById("foodName").value;
let price = document.getElementById("foodPrice").value;


if(name === "" || price === ""){
document.getElementById("msg").innerText = "Please fill all fields!";
} else {
document.getElementById("msg").innerText = "Food item added successfully!";
}
}