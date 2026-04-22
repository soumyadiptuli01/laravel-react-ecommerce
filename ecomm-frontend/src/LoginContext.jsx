import {createContext, useState, useEffect} from 'react'
export const LoginContext = createContext();

function LoginProvider({children}){
	const[loggedIn,setLoggedIn]=useState(false);
	useEffect(()=>{
		if(localStorage.getItem('id')){
			setLoggedIn(true);
		} else {
			setLoggedIn(false);
		}
	},[]);
	
	return (<LoginContext.Provider value={{loggedIn,setLoggedIn}}>
		{children}
	</LoginContext.Provider>);
	
}
export default LoginProvider;