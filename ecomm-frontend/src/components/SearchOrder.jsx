import {useState} from 'react'
function SearchOrder(){
	const[orderDetails,setOrderDetails]=useState(null);
	const[keyword,setKeyword]=useState("");
	const handleSearch=async()=>{
		let response = await fetch(`http://127.0.0.1:8000/api/v1/getorder/${keyword}`);
		response = await response.json();
		if(response.status==true){
			setOrderDetails(response);
		} else {
			setOrderDetails("");
			alert(response.message);
		}
	}
	console.log(orderDetails)
	return(
		<>
			<div className="container">

			  <h2>Search Orders</h2>
			  <div className="search-box">
				<input type="text" placeholder="Search by Order ID" onChange={(e)=>setKeyword(e.target.value)}/>
				<button className="btn" onClick={handleSearch}>Search</button>
			  </div>
			  
			  {
				  orderDetails ? (
					  <>
					  <div>
				  <h4 style={{'margin':"25px 0px"}}>Order Details</h4>
			  <div className="order-block">

				<div className="order-row">
				  <div>
					<strong>Order ID:</strong> #{orderDetails.order.id}
				  </div>
				  <div>
					<strong>Date:</strong> {new Date(orderDetails.order.created_at).toLocaleDateString("en-US", {
    year: "numeric",
    month: "short",
    day: "numeric",
  })}
				  </div>
				</div>

				<div className="order-row">
				  <div>
					<strong>Customer Name:</strong> {orderDetails.order.fullname}
				  </div>
				  <div>
					<strong>Email:</strong> {orderDetails.order.email}
				  </div>
				</div>

				<div className="order-row">
				  <div>
					<strong>Phone:</strong> {orderDetails.order.phone}
				  </div>
				</div>

				<div className="order-row">
				  <div>
					<strong>Shipping Address:</strong>
					{orderDetails.order.address}, {orderDetails.order.city}, {orderDetails.order.zipcode}
				  </div>
				</div>

			  </div>
			  
			  <h4 style={{'margin':"25px 0px"}}>Order Item Details</h4>
			  <table className="orders-table">

				<thead>
				  <tr>
					<th>Quantity</th>
					<th>Product</th>
					<th>Price</th>
				  </tr>
				</thead>

				<tbody>
				{
					orderDetails.order.orderitem.map((item)=>(
						<tr>
						<td>{item.quantity}</td>
						<td>{item.product}</td>
						<td>${item.price}</td>
					  </tr>
					))
				}
				  

				</tbody>
				</table>
				<div className="summary-wrapper">

				  <div className="order-summary">

					<div className="payment-method">
					  <h3>Payment Method</h3>
					  <p>{orderDetails.order.delivery}</p>
					</div>

					<div className="price-summary">

					  <div className="summary-row">
						<span>Subtotal</span>
						<span>${orderDetails.order.total}</span>
					  </div>

					  <div className="summary-row">
						<span>Shipping</span>
						<span>${orderDetails.order.shipping_charge}</span>
					  </div>

					  <div className="summary-row total">
						<span>Grand Total</span>
						<span>${(Number(orderDetails.order.total) + Number(orderDetails.order.shipping_charge)).toFixed(2)}</span>
					  </div>

					</div>

				  </div>

				</div>
			  
			  </div></>)
				  :
				  null
			  }
			  
			  

			</div>
		</>
	)
}
export default SearchOrder