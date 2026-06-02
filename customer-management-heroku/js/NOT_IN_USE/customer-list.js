import { customers } from "../data/customers.js";

const tbody = document.getElementById("customer");

// 初期化（再描画用）
tbody.innerHTML = "";

for (let i = 0; i < customers.length; i++) {
    const customer = customers[i];

    tbody.innerHTML += `
        <tr>
            <td>${customer.id}</td>
            <td>
                <p class="nameKana">${customer.nameKana}</p>
                <p class="td-name">${customer.name}</p>
            </td>
            <td class="hide">${customer.gender}</td>
            <td>${customer.birthday}</td>
            <td>${customer.company}</td>
            <td>${customer.email}</td>
            <td>${customer.phone}</td>
            <td>
                <p class="timeStamp">${customer.createdAt.split(" ")[0]}</p>
                <p class="timeStamp">${customer.createdAt.split(" ")[1]}</p>
            <td>
                <p class="timeStamp">${customer.updatedAt.split(" ")[0]}</p>
                <p class="timeStamp">${customer.updatedAt.split(" ")[1]}</p>
            </td>
            <td class="table-actions">
                <button class="btn btn-more">
                    <i class="fas fa-arrow-circle-right"></i>
                </button>
                <a href="./edit.html" class="btn btn-edit" data-id="${customer.id}">
                    <i class="fas fa-edit"></i>
                </a>
                <a class="btn btn-delete" data-id="${customer.id}">
                    <i class="fas fa-trash-alt"></i>
                </a>
            </td>
        </tr>
        `;
}
