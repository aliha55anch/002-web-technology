const devices = ["Router", "Laptop", "Mobile", "Computer"];

devices.forEach((device) => {
  console.log(device);
});

let find = prompt("Enter Device");
for (let i = 0; i < devices.length; i++) {
  if (devices[i] == find) {
    console.log("Device Found at Index", i);
    break;
  } else {
    console.log("Not Found");
  }
}

devices.sort()
console.log("Sorted", devices);

devices.reverse()
console.log("Reverse", devices);


