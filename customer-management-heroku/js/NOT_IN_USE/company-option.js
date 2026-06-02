import { companies } from "../data/companies.js";
;

for (let i = 0; i < companies.length; i++) {
    document.getElementById("company").innerHTML += `<option value='${companies[i].id}'>${companies[i].name}</option>` 
}
