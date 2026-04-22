import {useState, useEffect} from 'react';
function Home(){
	const[products,setProducts]=useState([]);
	const getProducts = async()=>{
		let response = await fetch("http://127.0.0.1:8000/api/v1/getproducts");
		response = await response.json();
		setProducts(response);
	}
	useEffect(()=>{
		getProducts()
	},[])
	return(
		<>
			<div className="container">
		  <div className="products">
		  {
			  products.status==true && products.products.map((product,index)=>(
				<div className="product-card" key={product.id}>
				  <img src={`http://127.0.0.1:8000/storage/productimage/${product.image}`} alt="" />
				  <h3>{product.title}</h3>
				  <p>${product.price}</p>
				  <a href={`/product/${product.id}`} className="btn">View Details</a>
				</div>
			  ))
			  
		  }

		  </div>
		</div>
		</>
	)
}
export default Home;