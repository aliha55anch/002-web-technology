let h1 = document.querySelector("h1");
let desc = document.getElementById("desc");
let myskills = document.getElementById("myskills");
let newPara = document.createElement("p");

console.log(h1.tagName);

desc.innerText = desc.innerText + " Updated using innerText";

myskills.innerHTML = `
    <ul>
        <li>MongoDB</li>
        <li>Express</li>
        <li>React</li>
        <li>Node.js</li>
    </ul>
`;

newPara.textContent = "This is <b>bold</b> text.";

document.body.appendChild(newPara);
