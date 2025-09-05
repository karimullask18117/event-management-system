export default function EventCard({event}:{event:any}){
  return (
    <div style={{border:'1px solid #ddd', padding:12, marginBottom:8}}>
      <h3>{event.name}</h3>
      <div>{new Date(event.start_time).toLocaleString()}</div>
    </div>
  );
}
