import {useParams} from 'react-router';
import {useState, useEffect} from 'react';
import { useSelector, useDispatch } from 'react-redux'
import { addtocart, removecart } from '../redux/features/cart/cartSlice'
function ProductDetails(){
	const param = useParams();
	const[product,setProduct]=useState([]);
	const dispatch = useDispatch();
	const cartData = useSelector((state)=>state.cart.items);
	const getProduct=async()=>{
		let response = await fetch(`http://127.0.0.1:8000/api/v1/product/${param.id}`);
		response = await response.json();
		setProduct(response.products);
		console.log(response.products)
	}
	useEffect(()=>{
		getProduct();
	},[]);
	
	const addToCart=(item)=>{
		dispatch(addtocart({
			...item,quantity:1
		}));
	}
	const removeCart=(id)=>{
		dispatch(removecart(id))
	}
	return(
		<>
		{
			product.map((item,index)=>(
				<div className="container">
			  <div className="product-card">
				<img src={`http://127.0.0.1:8000/storage/productimage/${item.image}`} alt="" style={{'width': '210px'}} />
				<h2>{item.title} </h2>
				<h3>Category: {item.category.title}</h3>
				<h3>Sku: {item.sku}</h3>
				<h3>Price: ${item.price}</h3>
				<p>{item.description}</p>
					{
						cartData.find((data)=>data.id===item.id) ? 
							<a className="btn" onClick={()=>removeCart(item.id)}>Remove</a>
							:
							<a className="btn" onClick={()=>addToCart(item)}>Add to Cart</a>
					}
				
			  </div>
			</div>
			))
		}
			
		</>
	)
}
export default ProductDetails