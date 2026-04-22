import { createContext, useState, useEffect } from 'react';
export const CategoryContext = createContext();

function CategoryProvider({children}){
	const[cat,setCat]=useState([]);
	const getCat=async()=>{
		let response = await fetch("http://127.0.0.1:8000/api/v1/getcategories");
		response = await response.json();
		setCat(response.cats);
	}
	useEffect(()=>{
		getCat();
	},[]);
	
	return(
		<CategoryContext.Provider value={cat}>
			{children}
		</CategoryContext.Provider>
	)
}
export default CategoryProvider;