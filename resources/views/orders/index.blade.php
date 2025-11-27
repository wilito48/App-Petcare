@extends('layouts.sbadmin')
@section('page-title', 'Mis Pedidos')
@section('content')
          <th>#</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Método Pago</th>
          <th>Total</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            <td>{!! $order->estado_badge !!}</td>
            <td>{{ $order->metodo_pago_formatted }}</td>
            <td class="font-weight-bold text-success">S/ {{ number_format($order->total, 2) }}</td>
            <td>
              <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">
                <i class="fas fa-eye"></i> Ver Detalle
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-4">
              <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
              <p class="text-muted">No tienes pedidos aún</p>
              <a href="{{ route('shop.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag mr-2"></i> Ir a la Tienda
              </a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <div class="mt-3">{{ $orders->links() }}</div>
  </div>
</div>
@endsection