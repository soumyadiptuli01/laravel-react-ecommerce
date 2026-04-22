import {useParams} from 'react-router';
import {useState, useEffect} from 'react';
function CategoryPage(){
	const param = useParams();
	const[product,setProduct]=useState([]);
	const getProduct=async()=>{
		let response = await fetch(`http://127.0.0.1:8000/api/v1/category/${param.id}`);
		response = await response.json();
		setProduct(response);
		console.log(response);
	}
	useEffect(()=>{
		getProduct();
	},[param.id])
	return(
		<>
			<div className="container">
			<h3 style={{'marginBottom':'12px'}}>Category: {product.cat}</h3>
			  <div className="products">
			  
			  {
				product.status ? product.products.map((item)=>(
					<div className="product-card" key={item.id}>
					  <img src={`http://127.0.0.1:8000/storage/productimage/${item.image}`} alt="" style={{'width': '210px'}} />
					  <h3>{item.title}</h3>
					  <p>${item.price}</p>
					  <a href={`/product/${item.id}`} className="btn">View Details</a>
					</div>
				))
				:
				<p>No products found</p>
			  }
				

			  </div>
			</div>
		</>
	)
}
export default CategoryPage