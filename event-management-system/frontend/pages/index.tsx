import useSWR from 'swr';
import { fetcher, apiBase } from '../lib/api';

export default function Home(){
  const { data, error } = useSWR(`${apiBase}/events`, fetcher);

  if (error) return <div>Failed to load events</div>;
  if (!data) return <div>Loading...</div>;

  return (
    <div style={{padding:20}}>
      <h1>Upcoming events</h1>
      <ul>
        {data.map((e:any)=> (
          <li key={e.id}>
            <a href={`/events/${e.id}`}>{e.name} — {new Date(e.start_time).toLocaleString()}</a>
          </li>
        ))}
      </ul>
    </div>
  );
}
