"use strict";

let btnPrintList = document.querySelector("#print");

btnPrintList.addEventListener("click", ()=>{
	let restorepage = document.body.innerHTML;
	let printarea = document.querySelector("#printList").innerHTML;

	document.body.innerHTML = printarea;
	window.print();

	document.body.innerHTML = restorepage;
	window.location.href = window.location.href;
}, false);