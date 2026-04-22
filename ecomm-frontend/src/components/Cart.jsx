import {useSelector, useDispatch} from 'react-redux';
import {updatequantity, removecart} from '../redux/features/cart/cartSlice'
import {Link} from 'react-router'
function Cart(){
	const cartData = useSelector((state)=>state.cart.items);
	const allTotal = cartData.reduce((accumulator, currentValue) => {
		return accumulator + (currentValue.price*currentValue.quantity);
	}, 0);
	const dispatch = useDispatch();
	const handleQuantity = (id,quantity)=>{
		dispatch(updatequantity({
			id,quantity
		}))
	}
	const removeCart = (id)=>{
		dispatch(removecart(id))
	}
	return(
		<>
			<div className="container">
			  <h2>Your Cart</h2>
			{
				cartData.length > 0 ?
					<table>
						<thead>
						  <tr>
							<th>Product</th>
							<th>Price</th>
							<th>Quantity</th>
							<th>Subtotal</th>
							<th>Action</th>
						  </tr>
						</thead>
						<tbody>
						{
							cartData.map((item)=>(
								<tr>
									<td>{item.title}</td>
									<td>${item.price}</td>
									<td><input type="number" min="1" value={item.quantity} onChange={(e)=>handleQuantity(item.id,Number(e.target.value))}/></td>
									<td>{(item.quantity*item.price).toFixed(2)}</td>
									<td><button className="btn" onClick={()=>removeCart(item.id)}>Remove</button></td>
								  </tr>
							))
						}
						  
						</tbody>
					  </table>
				:
				<p>Cart is empty</p>
			}
			  

			  <div className="total">
				Total: ${allTotal.toFixed(2)}
			  </div>

			  <br/>
			  <Link to="/checkout" className="btn">Proceed to Checkout</Link>
			</div>
		</>
	)
}
export default Cart