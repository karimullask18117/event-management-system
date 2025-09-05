import { useRouter } from 'next/router';
import useSWR from 'swr';
import { fetcher, apiBase } from '../../lib/api';

export default function EventPage(){
  const router = useRouter();
  const { id } = router.query;
  const { data, error } = useSWR(id ? `${apiBase}/events/${id}` : null, fetcher);

  if (error) return <div>Failed to load</div>;
  if (!data) return <div>Loading...</div>;

  return (
    <div style={{padding:20}}>
      <h1>{data.name}</h1>
      <p>{data.location}</p>
      <p>{new Date(data.start_time).toLocaleString()} — {new Date(data.end_time).toLocaleString()}</p>
      <p>Capacity: {data.max_capacity}</p>
      <a href="/">Back</a>
    </div>
  );
}
