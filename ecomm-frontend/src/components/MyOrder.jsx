import {useState, useEffect} from 'react'
function MyOrder(){
	const[orders,setOrders]=useState([]);
	const userid = localStorage.getItem('id');
	const getOrders=async()=>{
		let response = await fetch(`http://127.0.0.1:8000/api/v1/getuserorder/${userid}`);
		response = await response.json();
		setOrders(response);
	}
	useEffect(()=>{
		getOrders();
	},[])
	return(
		<>
			<div className="account-content">

					<h3 style={{'marginBottom':'15px'}}>My Orders</h3>
				<table>
				  <tr>
					<th>Order Id</th>
					<th>Order Date</th>
					<th>Action</th>
				  </tr>
				  {
					  orders.status && orders.orders.map((item)=>(
						<tr>
						<td>#{item.id}</td>
						<td>{new Date(item.created_at).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  })}</td>
						<td><a href={`/account/myorder/${item.id}`}>View</a></td>
					  </tr>
					  ))
				  }
				  
				</table>
				  </div>
		</>
	)
}
export default MyOrder