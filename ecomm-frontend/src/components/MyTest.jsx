import {useState, useMemo} from 'react'
function MyTest(){
	const[count,setCount]=useState(0);
	const[text,setText]=useState("");
	const double=useMemo(()=>{
		return count*2;
	},[count]);
	
	console.log(others);
	return(
		<>
			<h1>Home</h1>
			<p>{count}</p>
			<p>{text}</p>
			<p>{double}</p>
			<button onClick={()=>setCount(count+1)}>Click</button>
			<input type="text" onChange={(e)=>setText(e.target.value)} />
		</>
	)
}
export default MyTest